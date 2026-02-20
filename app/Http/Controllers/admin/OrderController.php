<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display orders list with search & pagination
     */
    public function index(Request $request): View
    {
        $query = Order::latest('id');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'like', "%{$keyword}%")
                  ->orWhere('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $orders = $query->paginate(10);
        return view('admin.order.list', compact('orders'));
    }

    /**
     * ✅ FIXED: Show order details page
     */
    public function show(Order $order): View
    {
        return view('admin.order.detail', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'order_status' => 'required|in:pending,delivered'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->order_status;
        $order->save();

        $statusText = ucfirst($request->order_status);
        return redirect()->route('order.index')
            ->with('success', "Order #{$id} status updated to {$statusText}!");
    }

    /**
     * Download PDF (Customer Details + Invoice)
     */
    public function downloadPDF($id = null)
    {
        if ($id === null || $id === 'all') {
            $orders = Order::latest('id')->get();
            $pdf = Pdf::loadView('admin.order.pdf_template', compact('orders'));
            return $pdf->download('all-orders-' . now()->format('d-m-Y-H-i') . '.pdf');
        }

        $order = Order::findOrFail($id);
        // Use customer details PDF
        $pdf = Pdf::loadView('admin.order.customer_pdf', compact('order'));
        return $pdf->download("customer-details-order-{$id}-" . now()->format('d-m-Y-H-i') . '.pdf');
    }

    /**
     * Delete order permanently
     */
    public function destroy($id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        $orderNumber = $order->id;
        $order->delete();
        
        return redirect()->route('order.index')
            ->with('success', "Order #{$orderNumber} deleted successfully.");
    }
}
