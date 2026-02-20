@extends('admin.layouts.app')
@section('title', 'All Orders')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <ul class="breadcrumbs mb-3 p-0 m-0 border-0">
                <li class="nav-home"><a href="{{ route('admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a>Orders</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a>All Orders</a></li>
            </ul>
            <div class="ms-auto">
                <a href="{{ route('admin.orders.downloadPDF', 'all') }}" class="btn btn-success btn-round">
                    <i class="fa fa-file-pdf"></i> Download All
                </a>
            </div>
        </div>

        @include('admin.dashboard.message')

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Orders List</h4>
                <form action="{{ route('order.index') }}" method="get" class="d-flex">
                    <input type="search" name="keyword" value="{{ Request::get('keyword') }}" class="form-control form-control-sm" placeholder="Search...">
                </form>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs nav-line nav-color-secondary mb-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">All ({{ count($orders) }})</a>
                    </li>
                </ul>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                    <td>${{ number_format($order->grand_total, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $order->status == 'pending' ? 'badge-warning' : 'badge-success' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                                    <td>
                                        <div class="form-button-action">
                                            <a href="{{ route('admin.orders.downloadPDF', $order->id) }}" class="btn btn-link btn-danger p-0 pe-2"><i class="fa fa-file-pdf fa-lg"></i></a>
                                            <a href="#" class="btn btn-link btn-primary p-0 pe-2"><i class="fa fa-edit"></i></a>
                                            
                                            {{-- Delete Form Fixed --}}
                                            <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link btn-danger p-0"><i class="fa fa-times"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center">No orders found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection