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
                    <i class="fa fa-file-pdf"></i> Download All PDFs
                </a>
            </div>
        </div>

        @include('admin.dashboard.message')

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Orders List ({{ $orders->total() }})</h4>
                <form action="{{ route('order.index') }}" method="get" class="d-flex">
                    <input type="search" name="keyword" value="{{ Request::get('keyword') }}" 
                           class="form-control form-control-sm me-2" placeholder="Search ID, name, email..." style="width: 280px;">
                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="8%">ID</th>
                                <th>Customer Details</th>
                                <th width="12%">Total</th>
                                <th width="12%">Status</th>
                                <th width="12%">Payment</th>
                                <th width="14%">Date</th>
                                <th width="25%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>
                                        <div class="mb-1">
                                            <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>
                                            <br><small class="text-muted">{{ $order->email }}</small>
                                        </div>
                                        {{-- **ADDRESS SHOW** --}}
                                        @if($order->address)
                                        <small class="text-muted">
                                            <i class="fa fa-map-marker-alt"></i> 
                                            {{ Str::limit($order->address, 40) }}
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>₹ {{ number_format($order->grand_total, 2) }}</strong>
                                        @if($order->coupon_discount && $order->coupon_discount > 0)
                                        <br><small class="text-success">Save ₹
                                            {{ number_format($order->coupon_discount, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php $status = $order->status ?? 'pending'; @endphp
                                        <span class="badge badge-lg 
                                            @if($status == 'pending') badge-warning text-dark
                                            @elseif($status == 'delivered') badge-success
                                            @else badge-secondary @endif">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if($order->payment_status == 'paid') badge-success
                                            @elseif($order->payment_status == 'pending') badge-warning
                                            @else badge-danger @endif">
                                            {{ ucfirst($order->payment_status ?? 'Pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <!-- Status Update -->
                                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-inline me-1">
                                                @csrf
                                                <select name="order_status" class="form-select form-select-sm" style="width: 110px;" onchange="this.form.submit()">
                                                    <option value="pending" {{ ($order->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                </select>
                                            </form>

                                            <!-- View Details -->
                                            <a href="{{ route('order.show', $order->id) }}" class="btn btn-outline-primary btn-sm" title="View Details">
                                                <i class="fa fa-eye"></i>
                                            </a>

                                            <!-- PDF -->
                                            <a href="{{ route('admin.orders.downloadPDF', $order->id) }}" 
                                               class="btn btn-outline-success btn-sm" title="Download Invoice">
                                                <i class="fa fa-file-pdf"></i>
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" class="d-inline ms-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        onclick="return confirm('Delete order #{{ $order->id }}?')"
                                                        title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted mb-2">No orders found</h5>
                                            <p class="text-muted mb-0">{{ request('keyword') ? 'No orders match your search.' : 'No orders yet.' }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.badge-lg {
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.45em 0.75em;
    min-width: 80px;
    text-align: center;
}

select.form-select-sm {
    font-size: 0.8rem;
}

.btn-group .btn {
    border-radius: 0.375rem;
}

.table th {
    font-weight: 600;
    border-top: none;
}
</style>
@endsection
