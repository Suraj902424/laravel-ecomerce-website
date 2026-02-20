@extends('front.profile.layouts.app')
@section('title', 'Orders List - ')

@section('content')
<div class="container">
    <div class="page-inner">
        
        {{-- Message Alert --}}
        @include('admin.dashboard.message')
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Orders List</h4>
                
                {{-- Search Form --}}
                <form action="" method="get" class="d-flex">
                    <input type="search" name="keyword" value="{{ Request::get('keyword') }}" 
                           class="form-control form-control-sm" placeholder="Search orders...">
                </form>
            </div>

            <div class="card-body">
                {{-- Tabs / Filter Navigation --}}
                <ul class="nav nav-tabs nav-line nav-color-secondary mb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.orderList') ? 'active' : '' }}" href="{{ route('front.orderList') }}">
                            All ({{ $orders->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.orderPendingList') ? 'active' : '' }}" href="{{ route('front.orderPendingList') }}">
                            Pending ({{ $orders->where('status', 'pending')->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.orderDeliveredList') ? 'active' : '' }}" href="{{ route('front.orderDeliveredList') }}">
                            Delivered ({{ $orders->where('status', 'delivered')->count() }})
                        </a>
                    </li>
                </ul>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)                                   
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                    <td>{{ $order->email }}</td>
                                    {{-- Rupee Symbol Applied Here --}}
                                    <td class="fw-bold">₹{{ number_format($order->grand_total, 2) }}</td>
                                    <td>
                                        @if ($order->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif ($order->status == 'shipped')
                                            <span class="badge badge-primary">Shipped</span>
                                        @else
                                            <span class="badge badge-success">Delivered</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('front.orderDetail', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>                           
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection