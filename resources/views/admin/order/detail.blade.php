@extends('admin.layouts.app')
@section('title', 'Customer Details - Order #' . $order->id)

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <ul class="breadcrumbs mb-3 p-0 m-0 border-0">
                <li class="nav-home"><a href="{{ route('admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('order.index') }}">Orders</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a>Order #{{ $order->id }}</a></li>
            </ul>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('admin.orders.downloadPDF', $order->id) }}" class="btn btn-success btn-round btn-sm">
                    <i class="fa fa-file-pdf"></i> PDF Invoice
                </a>
                <a href="{{ route('order.index') }}" class="btn btn-secondary btn-round btn-sm">
                    <i class="icon-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>

        @include('admin.dashboard.message')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="fa fa-user text-primary me-2"></i>
                            Customer Details - Order #{{ $order->id }}
                        </h4>
                        <div class="badge badge-lg 
                            @if($order->status == 'pending') badge-warning text-dark
                            @elseif($order->status == 'delivered') badge-success
                            @else badge-secondary @endif">
                            {{ ucfirst($order->status ?? 'Pending') }}
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name:</label>
                                <h5 class="text-primary mb-0">{{ $order->first_name }} {{ $order->last_name }}</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email:</label>
                                <p class="mb-0">{{ $order->email }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Phone:</label>
                                <p class="mb-0">{{ $order->mobile ?? $order->phone ?? 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Order Date:</label>
                                <p class="mb-0 text-muted">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold">Delivery Address:</label>
                                @if($order->address)
                                    <div class="alert alert-info p-3">
                                        <i class="fa fa-map-marker-alt me-2"></i>
                                        <strong>{{ $order->address }}</strong>
                                        @if($order->apartment) , {{ $order->apartment }} @endif
                                        <br>
                                        <small class="text-muted">
                                            <i class="fa fa-map-pin me-1"></i>
                                            PIN: {{ $order->zip }} | 
                                            <i class="fa fa-city me-1"></i>
                                            {{ $order->city }}, {{ $order->state }}
                                        </small>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fa fa-exclamation-triangle me-2"></i>
                                        No address provided
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Grand Total:</label>
                                {{-- Changed $ to ₹ --}}
                                <h4 class="text-success mb-0">₹{{ number_format($order->grand_total, 2) }}</h4>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Payment Status:</label>
                                <span class="badge badge-lg 
                                    @if($order->payment_status == 'paid') badge-success
                                    @elseif($order->payment_status == 'pending') badge-warning
                                    @else badge-danger @endif">
                                    {{ ucfirst($order->payment_status ?? 'Pending') }}
                                </span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Items Count:</label>
                                <h5 class="mb-0">{{ $order->items_count ?? 1 }}</h5>
                            </div>
                        </div>

                        @if($order->discount && $order->discount > 0)
                        <div class="alert alert-success">
                            <i class="fa fa-tag me-2"></i>
                            {{-- Changed $ to ₹ --}}
                            <strong>Coupon Discount Applied:</strong> ₹{{ number_format($order->discount, 2) }}
                        </div>
                        @endif

                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-md-4">
                                <label class="form-label fw-bold d-block">Update Order Status:</label>
                                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 200px;">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </div>
                            <div class="col-md-8 text-end">
                                <a href="{{ route('admin.orders.downloadPDF', $order->id) }}" class="btn btn-success btn-lg">
                                    <i class="fa fa-file-pdf me-2"></i>Download GST Invoice
                                </a>
                                <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-lg ms-2">
                                    Back to Orders
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.alert { border-radius: 8px; border: none; }
.form-label { color: #495057; font-size: 0.95rem; }
.card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: 1px solid rgba(0, 0, 0, 0.125); }
.badge-lg { padding: 0.5rem 1rem; font-size: 0.9rem; }
</style>
@endsection