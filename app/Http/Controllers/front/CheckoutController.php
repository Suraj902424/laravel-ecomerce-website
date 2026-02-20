<?php

namespace App\Http\Controllers\front;

use Stripe\Stripe;
use Stripe\Charge;
use App\Models\Order;
use App\Mail\OrderMail;
use App\Models\Product;
use App\Models\Country;
use App\Models\Shipping;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Gloudemans\Shoppingcart\Facades\Cart;
use Exception;

class CheckoutController extends Controller
{
    /**
     * View Checkout Page
     */
    public function viewCheckout()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('front.userLogin');
        }

        Cart::instance($user->id);
        if (Cart::count() == 0) {
            return redirect()->route('front.shop');
        }

        $customerAddress = CustomerAddress::where('user_id', $user->id)->first();
        $countries = Country::orderBy('name', 'asc')->get();
        
        // Formatting subtotal for calculation
        $subTotal = (float) str_replace(',', '', cartTotal());
        $totalQty = (int) Cart::count();

        $shipping = 0;
        $shippingInfo = null;

        if ($customerAddress) {
            $shippingInfo = Shipping::where('country_id', $customerAddress->country_id)->first();
        }

        // Fallback to Rest of World if no specific country shipping exists
        if (!$shippingInfo) {
            $shippingInfo = Shipping::where('country_id', 'rest_of_world')->first();
        }

        if ($shippingInfo) {
            $shipping = $totalQty * (float)$shippingInfo->amount;
        }

        $grandTotal = $subTotal + $shipping;

        return view('front.pages.checkout', [
            'countries'       => $countries,
            'user'            => $user,
            'customerAddress' => $customerAddress,
            'shippingCharge'  => $shipping,
            'grandTotal'      => $grandTotal
        ]);
    }

    /**
     * Process Order (COD & Stripe)
     */
    public function checkoutProcess(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'first_name'     => 'required|min:3',
            'last_name'      => 'required',
            'email'          => 'required|email',
            'country'        => 'required',
            'address'        => 'required|min:10',
            'city'           => 'required',
            'state'          => 'required',
            'zip'            => 'required',
            'phone'          => 'required',
            'payment_method' => 'required|in:cod,stripe',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $user = Auth::user();
        Cart::instance($user->id);
        
        $subTotal = (float) str_replace(',', '', cartTotal());
        $totalQty = (int) Cart::count();

        // 2. Shipping & Discount Logic
        $shippingInfo = Shipping::where('country_id', $request->country)->first() 
                        ?? Shipping::where('country_id', 'rest_of_world')->first();
        
        $shipping = ($shippingInfo) ? ($totalQty * (float)$shippingInfo->amount) : 0;
        
        // Placeholder for future discount logic
        $discount = 0; 
        $grandTotal = ($subTotal - $discount) + $shipping;

        // 3. Payment Handling
        $paymentStatus = 'not paid';
        if ($request->payment_method == 'stripe') {
            try {
                Stripe::setApiKey(env('STRIPE_SECRET'));
                Charge::create([
                    'amount'      => round($grandTotal * 100), // INR Paisa
                    'currency'    => 'inr',
                    'source'      => $request->stripeToken,
                    'description' => 'Order for ' . $user->email,
                ]);
                $paymentStatus = 'paid';
            } catch (Exception $e) {
                return response()->json(['status' => false, 'message' => 'Payment Error: ' . $e->getMessage()]);
            }
        }

        // 4. Save Order to Database
        try {
            // Update User Address Profile
            CustomerAddress::updateOrCreate(
                ['user_id' => $user->id],
                $request->only(['first_name', 'last_name', 'email', 'phone', 'address', 'apartment', 'city', 'state', 'zip', 'note']) 
                + ['country_id' => $request->country]
            );

            // Create Order
            $order = new Order();
            $order->user_id        = $user->id;
            $order->subtotal       = $subTotal;
            $order->shipping       = $shipping;
            $order->discount       = $discount;
            $order->grand_total    = $grandTotal;
            $order->payment_status = $paymentStatus;
            $order->status         = 'pending';
            $order->payment_method = $request->payment_method;
            
            // Snapshot Billing Info
            $order->first_name = $request->first_name;
            $order->last_name  = $request->last_name;
            $order->email      = $request->email;
            $order->phone      = $request->phone;
            $order->address    = $request->address;
            $order->apartment  = $request->apartment;
            $order->city       = $request->city;
            $order->state      = $request->state;
            $order->zip        = $request->zip;
            $order->country_id = $request->country;
            $order->note       = $request->note;
            $order->save();

            // 5. Store Items & Update Stock
            foreach (Cart::content() as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->id,
                    'name'       => $item->name,
                    'qty'        => $item->qty,
                    'price'      => $item->price,
                    'total'      => $item->price * $item->qty,
                ]);

                Product::where('id', $item->id)->decrement('qty', $item->qty);
            }

            // 6. Finalize
            try {
                Mail::to($order->email)->send(new OrderMail(['order' => $order]));
            } catch (Exception $e) {}

            Cart::destroy();

            return response()->json([
                'status'  => true,
                'message' => 'Order placed successfully',
                'orderid' => $order->id
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => false, 
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * AJAX Summary Update
     */
    public function getOrderSummery(Request $request)
    {
        $user = Auth::user();
        Cart::instance($user->id);
        
        $subTotal = (float) str_replace(',', '', cartTotal());
        $totalQty = (int) Cart::count();
        $shippingCharge = 0;

        if ($request->country_id) {
            $shippingInfo = Shipping::where('country_id', $request->country_id)->first() 
                            ?? Shipping::where('country_id', 'rest_of_world')->first();
            
            if ($shippingInfo) {
                $shippingCharge = $totalQty * (float)$shippingInfo->amount;
            }
        }

        return response()->json([
            'status'         => true,
            'grandTotal'     => number_format($subTotal + $shippingCharge, 2),
            'shippingCharge' => number_format($shippingCharge, 2)
        ]);
    }
}