@extends('layouts.app')

@section('title', 'Order History | POS System')
@section('page-heading', 'Order History')

@section('content')

<style>
.alert-box.success-alert{
    padding:14px 18px;
    border-radius:16px;
    margin-bottom:20px;
    color:#fff;
    background:rgba(34,197,94,.18);
    border:1px solid rgba(34,197,94,.30);
    backdrop-filter:blur(12px);
}

.table-card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:24px;
    padding:24px;
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 12px 30px rgba(0,0,0,.18);
}

.table-card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.table-card-header h2{
    color:#fff;
    font-size:26px;
    margin-bottom:6px;
}

.table-card-header p{
    color:rgba(255,255,255,.72);
    font-size:14px;
}

.primary-action-btn{
    text-decoration:none;
    padding:12px 18px;
    border-radius:14px;
    font-size:14px;
    font-weight:600;
    color:#fff;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    box-shadow:0 10px 20px rgba(59,130,246,.25);
    transition:.3s ease;
}

.primary-action-btn:hover{
    transform:translateY(-2px);
}

.table-wrapper{
    overflow-x:auto;
    border-radius:18px;
}

.custom-table{
    width:100%;
    border-collapse:collapse;
    min-width:1100px;
}

.custom-table thead tr{
    background:rgba(255,255,255,.08);
}

.custom-table th,
.custom-table td{
    padding:14px 16px;
    text-align:left;
    color:#fff;
    font-size:14px;
    border-bottom:1px solid rgba(255,255,255,.08);
    vertical-align:top;
}

.custom-table th{
    font-weight:700;
    font-size:13px;
}

.custom-table tbody tr{
    transition:.25s ease;
}

.custom-table tbody tr:hover{
    background:rgba(255,255,255,.05);
}

.status-badge{
    display:inline-block;
    padding:8px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.3px;
}

.status-pending{
    color:#fff;
    background:linear-gradient(135deg,#f59e0b,#f97316);
}

.empty-state{
    text-align:center;
    padding:30px;
    color:rgba(255,255,255,.70);
}

@media(max-width:576px){
    .table-card{
        padding:18px;
    }

    .table-card-header h2{
        font-size:22px;
    }

    .primary-action-btn{
        width:100%;
        text-align:center;
    }
}
</style>

@if(session('success'))
<div class="alert-box success-alert">
    {{ session('success') }}
</div>
@endif

<div class="table-card">
    <div class="table-card-header">
        <div>
            <h2>Order History</h2>
            <p>All generated bills before payment processing.</p>
        </div>

        <a href="{{ route('billing.index') }}" class="primary-action-btn">
            + New Billing
        </a>
    </div>

    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order Number</th>
                    <th>Customer Type</th>
                    <th>Customer</th>
                    <th>Billed By</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Created At</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $order->customer_type)) }}</td>

                        <td>
                            @if($order->customer)
                                {{ $order->customer->customer_name }}
                                ({{ $order->customer->customer_phone }})
                            @else
                                Walk-in Customer
                            @endif
                        </td>

                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>

                        <td>
                            <span class="status-badge status-pending">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            No orders found yet. Create your first bill.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection