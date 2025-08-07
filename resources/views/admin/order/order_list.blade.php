@extends('layouts.admin_app')

@section('content')
<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Order List</h4>
                    </div>
                    <div>
                        {{-- Filter dropdown --}}
                        <form method="GET" action="{{ route('admin.order.order_list') }}" class="d-inline-block">
                            <select name="status" onchange="this.form.submit()" class="form-select">
                                <option value="">All</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                    Approved</option>
                                <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>
                                    Declined</option>
                            </select>
                        </form>
                    </div>
                </div>

                <div class="card-body">
                    <div class="custom-table-effect table-responsive custom-table-search">
                        <table class="mb-0 table table-bordered custom-datatable-border" id="datatable">
                            <thead>
                                <tr class="bg-white">
                                    <th class="bg-primary text-white">ID</th>
                                    <th class="bg-primary text-white">User</th>
                                    <th class="bg-primary text-white">Book</th>
                                    <th class="bg-primary text-white">Quantity</th>
                                    <th class="bg-primary text-white">Amount</th>
                                    <th class="bg-primary text-white">Order Status</th>
                                    <th class="bg-primary text-white">Created At</th>
                                    <th class="bg-primary text-white">Updated At</th>
                                    <th class="bg-primary text-white">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>{{ $order->book->title ?? '-' }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>{{ $order->amount }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($order->order_status == 'approved') bg-success
                                            @elseif($order->order_status == 'declined') bg-danger
                                            @else bg-warning @endif">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                    <td>{{ $order->updated_at->format('Y-m-d') }}</td>
                                    <td>
                                        @if($order->order_status === 'pending')
                                        <form action="{{ route('admin.book_orders.update_status', $order->id) }}"
                                            method="POST" class="d-inline-block">
                                            @csrf
                                            <input type="hidden" name="order_status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.book_orders.update_status', $order->id) }}"
                                            method="POST" class="d-inline-block">
                                            @csrf
                                            <input type="hidden" name="order_status" value="declined">
                                            <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                        </form>
                                        @else
                                        <em>No action</em>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Pagination with filters --}}
                        {{ $orders->appends(['status' => request('status')])->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection