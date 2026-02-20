<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\OrderName;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderNameController extends Controller
{
    /**
     * Display a listing of orders from the 'order_names' table.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View 
    {
        // Query builder start kar rahe hain
        $orders = OrderName::latest('id');

        // Search Functionality (Optional: Agar search bar lagana chahen)
        if (!empty($request->get('keyword'))) {
            $orders = $orders->where('first_name', 'like', '%'.$request->get('keyword').'%')
                            ->orWhere('last_name', 'like', '%'.$request->get('keyword').'%')
                            ->orWhere('email', 'like', '%'.$request->get('keyword').'%');
        }

        // Pagination ke saath data fetch
        $orders = $orders->paginate(10);

        return view('admin.orders.list', compact('orders'));
    }
}