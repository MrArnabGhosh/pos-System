@extends('layouts.app')

@section('title', 'Edit Product | POS System')
@section('page-heading', 'Edit Product')

@section('content')

<style>
    .alert-box.error-alert{
        padding:16px 18px;
        border-radius:18px;
        margin-bottom:20px;
        background:rgba(239,68,68,0.14);
        border:1px solid rgba(239,68,68,0.28);
        color:#fff;
        backdrop-filter:blur(12px);
    }

    .alert-box.error-alert ul{
        margin:0;
        padding-left:18px;
    }

    .form-card{
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.12);
        border-radius:24px;
        padding:28px;
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        box-shadow:0 12px 30px rgba(0,0,0,0.18);
    }

    .form-card-header{
        margin-bottom:24px;
    }

    .form-card-header h2{
        color:#fff;
        font-size:28px;
        margin-bottom:8px;
    }

    .form-card-header p{
        color:rgba(255,255,255,0.72);
        font-size:14px;
    }

    .form-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
        gap:18px;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-group label{
        display:block;
        margin-bottom:8px;
        color:#fff;
        font-size:14px;
        font-weight:600;
    }

    .form-group input,
    .form-group textarea{
        width:100%;
        border:none;
        outline:none;
        padding:14px 16px;
        border-radius:16px;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.10);
        color:#fff;
        font-size:14px;
    }

    .form-group input:focus,
    .form-group textarea:focus{
        border-color:rgba(59,130,246,0.55);
        box-shadow:0 0 0 4px rgba(59,130,246,0.10);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder{
        color:rgba(255,255,255,0.45);
    }

    textarea{
        resize:none;
    }

    .form-actions{
        display:flex;
        gap:14px;
        flex-wrap:wrap;
        margin-top:10px;
    }

    .primary-action-btn,
    .secondary-action-btn{
        text-decoration:none;
        border:none;
        cursor:pointer;
        padding:12px 20px;
        border-radius:14px;
        font-size:14px;
        font-weight:600;
        transition:0.3s ease;
    }

    .primary-action-btn{
        color:#fff;
        background:linear-gradient(135deg,#3b82f6,#8b5cf6);
        box-shadow:0 10px 20px rgba(59,130,246,0.25);
    }

    .secondary-action-btn{
        color:#fff;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.10);
    }

    .primary-action-btn:hover,
    .secondary-action-btn:hover{
        transform:translateY(-2px);
    }

    @media(max-width:576px){
        .form-card{
            padding:18px;
        }

        .form-card-header h2{
            font-size:22px;
        }

        .form-actions{
            flex-direction:column;
        }

        .primary-action-btn,
        .secondary-action-btn{
            width:100%;
            text-align:center;
        }
    }
</style>

@if($errors->any())
    <div class="alert-box error-alert">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-card-header">
        <h2>Update Product</h2>
        <p>Edit product details and save changes.</p>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="custom-form">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text"
                       name="product_name"
                       id="product_name"
                       value="{{ old('product_name', $product->product_name) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="barcode">Barcode</label>
                <input type="text"
                       name="barcode"
                       id="barcode"
                       value="{{ old('barcode', $product->barcode) }}"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label for="product_description">Product Description</label>
            <textarea name="product_description"
                      id="product_description"
                      rows="4">{{ old('product_description', $product->product_description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Price (₹)</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   id="price"
                   value="{{ old('price', $product->price) }}"
                   required>
        </div>

        <div class="form-actions">
            <button type="submit" class="primary-action-btn">Update Product</button>
            <a href="{{ route('products.index') }}" class="secondary-action-btn">Back to Products</a>
        </div>
    </form>
</div>

@endsection