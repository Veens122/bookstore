@extends('layouts.admin_app')

@section('content')
<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Book Transactions</h4>
                    </div>
                    <form action="{{ route('admin.transactions') }}" method="GET">
                        <label>
                            Filter by status:
                            <select name="status" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>✅ Success
                                </option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>❌ Failed
                                </option>
                            </select>
                        </label>
                    </form>
                </div>

                <div class="card-body">
                    <div class="custom-table-effect table-responsive custom-table-search">
                        <table class="mb-0 table table-bordered custom-datatable-border" id="datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User Name</th>
                                    <th>Book Title</th>
                                    <th>Amount</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Transaction Ref</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($transactions->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-danger text-center">You have no failed transactions</td>
                                </tr>
                                @else
                                @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->id }}</td>
                                    <td>{{ $transaction->user->name ?? '-' }}</td>
                                    <td>{{ $transaction->book->title ?? '-' }}</td>
                                    <td>{{ $transaction->amount }}</td>
                                    <td>{{ $transaction->quantity }}</td>
                                    <td>{{ ucfirst($transaction->status) }}</td>
                                    <td>{{ $transaction->transaction_ref }}</td>
                                    <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>

                                    <!-- <td>
                                        <div class="d-flex gap-1 align-items-center list-user-action"> -->
                                    <!-- Approve button -->
                                    <!-- <form action="{{ route('admin.transactions.approve', $transaction->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="bg-success-subtle rounded border-0"
                                                    data-toggle="tooltip" data-placement="top" title="Approve">
                                                    <i class="ph ph-check text-success custom-ph-icons"></i>
                                                </button>
                                            </form> -->

                                    <!-- Decline button -->
                                    <!-- <form action="{{ route('admin.transactions.decline', $transaction->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="bg-danger-subtle rounded border-0"
                                                    data-toggle="tooltip" data-placement="top" title="Decline">
                                                    <i class="ph ph-x text-danger custom-ph-icons"></i>
                                                </button>
                                            </form> -->
                                    <!-- </div>
                                    </td> -->

                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>


                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection