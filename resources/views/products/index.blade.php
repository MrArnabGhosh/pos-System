@extends('layouts.app')

@section('title', 'All Products | POS System')
@section('page-heading', 'All Products')

@section('content')

<style>
    .alert-box.success-alert{
        padding:14px 18px;
        border-radius:16px;
        margin-bottom:20px;
        color:#fff;
        background:rgba(34,197,94,0.18);
        border:1px solid rgba(34,197,94,0.30);
        backdrop-filter:blur(12px);
    }

    .table-card{
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.12);
        border-radius:24px;
        padding:24px;
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        box-shadow:0 12px 30px rgba(0,0,0,0.18);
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
        color:rgba(255,255,255,0.72);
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
        box-shadow:0 10px 20px rgba(59,130,246,0.25);
        transition:0.3s ease;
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
        min-width:950px;
    }

    .custom-table thead tr{
        background:rgba(255,255,255,0.08);
    }

    .custom-table th,
    .custom-table td{
        padding:14px 16px;
        text-align:left;
        color:#fff;
        font-size:14px;
        border-bottom:1px solid rgba(255,255,255,0.08);
        vertical-align:top;
    }

    .custom-table th{
        font-weight:700;
        font-size:13px;
        letter-spacing:.3px;
    }

    .custom-table tbody tr{
        transition:0.25s ease;
    }

    .custom-table tbody tr:hover{
        background:rgba(255,255,255,0.05);
    }

    .table-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
    }

    .edit-btn,
    .delete-btn{
        border:none;
        cursor:pointer;
        text-decoration:none;
        padding:9px 14px;
        border-radius:12px;
        font-size:13px;
        font-weight:600;
        color:#fff;
        transition:0.3s ease;
    }

    .edit-btn{
        background:linear-gradient(135deg,#06b6d4,#3b82f6);
    }

    .delete-btn{
        background:linear-gradient(135deg,#ef4444,#f97316);
    }

    .edit-btn:hover,
    .delete-btn:hover{
        transform:translateY(-2px);
    }

    .empty-state{
        text-align:center;
        padding:30px;
        color:rgba(255,255,255,0.70);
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
            <h2>Product List</h2>
            <p>Manage all available products for your POS system.</p>
        </div>

        <a href="{{ route('products.create') }}" class="primary-action-btn">
            + Add Product
        </a>
    </div>

    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Barcode</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->product_description ?? 'N/A' }}</td>
                        <td>₹{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->barcode }}</td>
                        <td>{{ $product->created_at->format('d M Y, h:i A') }}</td>

                        <td>
                            <div class="table-actions">
                                <a href="{{ route('products.edit', $product->id) }}" class="edit-btn">
                                    Update
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            No products found. Add your first product.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection