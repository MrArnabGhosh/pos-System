@extends('layouts.app')

@section('title', 'Billing | POS System')
@section('page-heading', 'Billing')

@section('content')

<style>
.billing-page-layout{
    display:grid;
    grid-template-columns:380px 1fr;
    gap:22px;
}
.billing-panel .form-card,
.billing-cart-section .table-card,
.summary-card,
.bill-modal-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:24px;
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 12px 30px rgba(0,0,0,0.18);
}
.form-card,.table-card{padding:24px;}
.alert-box{
    padding:14px 18px;
    border-radius:16px;
    margin-bottom:18px;
    color:#fff;
}
.success-alert{background:rgba(34,197,94,.18);border:1px solid rgba(34,197,94,.30);}
.error-alert{background:rgba(239,68,68,.14);border:1px solid rgba(239,68,68,.28);}
.error-alert ul{margin:0;padding-left:18px;}

.form-card-header h2,.table-card-header h2,.bill-modal-header h2{
    color:#fff;font-size:24px;margin-bottom:6px;
}
.form-card-header p,.table-card-header p,.bill-modal-header p{
    color:rgba(255,255,255,.72);font-size:14px;
}
.form-card-header,.table-card-header{margin-bottom:20px;}

.form-group{margin-bottom:16px;}
.form-group label{
    display:block;
    margin-bottom:8px;
    color:#fff;
    font-size:14px;
    font-weight:600;
}
.form-group input,
.form-group select{
    width:100%;
    border:none;
    outline:none;
    padding:14px 16px;
    border-radius:16px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
    color:#fff;
    font-size:14px;
}
.form-group select option{color:#111;}
.form-group input::placeholder{color:rgba(255,255,255,.45);}
.form-group input:focus,
.form-group select:focus{
    border-color:rgba(59,130,246,.55);
    box-shadow:0 0 0 4px rgba(59,130,246,.10);
}

.billing-divider{
    height:1px;
    background:rgba(255,255,255,.08);
    margin:20px 0;
}

.primary-action-btn,
.secondary-action-btn,
.delete-btn{
    border:none;
    cursor:pointer;
    text-decoration:none;
    padding:12px 18px;
    border-radius:14px;
    color:#fff;
    font-size:14px;
    font-weight:600;
    transition:.3s ease;
}
.primary-action-btn{
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    box-shadow:0 10px 20px rgba(59,130,246,.25);
}
.secondary-action-btn{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
}
.delete-btn{
    background:linear-gradient(135deg,#ef4444,#f97316);
}
.primary-action-btn:hover,
.secondary-action-btn:hover,
.delete-btn:hover{
    transform:translateY(-2px);
}
.full-width-btn,
.generate-btn{width:100%;}

.table-wrapper{overflow-x:auto;border-radius:18px;}
.custom-table{
    width:100%;
    border-collapse:collapse;
    min-width:700px;
}
.custom-table thead tr{background:rgba(255,255,255,.08);}
.custom-table th,
.custom-table td{
    padding:14px 16px;
    text-align:left;
    color:#fff;
    font-size:14px;
    border-bottom:1px solid rgba(255,255,255,.08);
}
.custom-table tbody tr:hover{background:rgba(255,255,255,.05);}
.empty-state{
    text-align:center;
    padding:30px;
    color:rgba(255,255,255,.70);
}

.billing-summary-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:16px;
    margin-top:18px;
}
.summary-card{
    padding:18px;
}
.summary-card h3{
    color:rgba(255,255,255,.72);
    font-size:14px;
    margin-bottom:10px;
}
.summary-card p{
    color:#fff;
    font-size:28px;
    font-weight:700;
}

.billing-generate-btn-wrap{margin-top:18px;}

.bill-modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    z-index:9999;
}
.bill-modal-overlay.show{display:flex;}
.bill-modal-card{
    width:100%;
    max-width:1100px;
    max-height:90vh;
    overflow:auto;
    padding:24px;
}
.bill-modal-header,
.bill-modal-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}
.bill-modal-header{margin-bottom:20px;}
.bill-modal-close-btn{
    width:42px;
    height:42px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:26px;
    color:#fff;
    background:rgba(255,255,255,.08);
}
.bill-preview-top{
    display:grid;
    grid-template-columns:1fr 320px;
    gap:18px;
}
.bill-preview-customer,
.bill-preview-summary-box{
    padding:18px;
    border-radius:18px;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
}
.bill-preview-customer h3,
.bill-preview-summary-box h3{
    color:#fff;
    margin-bottom:12px;
}
.bill-preview-customer p,
.bill-preview-summary-box p{
    color:rgba(255,255,255,.82);
    margin-bottom:8px;
}
.payable-amount{
    font-size:18px;
    color:#fff !important;
    font-weight:700;
}
.bill-modal-footer{
    margin-top:20px;
    justify-content:flex-end;
}

@media(max-width:991px){
    .billing-page-layout{grid-template-columns:1fr;}
    .bill-preview-top{grid-template-columns:1fr;}
}
@media(max-width:576px){
    .form-card,.table-card,.bill-modal-card{padding:18px;}
    .billing-summary-grid{grid-template-columns:1fr;}
    .bill-modal-footer{
        flex-direction:column;
        align-items:stretch;
    }
    .bill-modal-footer button,
    .bill-modal-footer a{width:100%;}
}
</style>

@if(session('success'))
<div class="alert-box success-alert">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert-box error-alert">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert-box error-alert">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@php
$cartTotal = collect($cart)->sum('line_total');
$totalItems = collect($cart)->sum('quantity');
@endphp

<div class="billing-page-layout">

<div class="billing-panel">
<div class="form-card">
<div class="form-card-header">
<h2>Customer & Scan</h2>
<p>Select saved customer or capture walk-in customer details.</p>
</div>

<form action="{{ route('billing.generateBill') }}" method="POST" id="generateBillForm">
@csrf

<div class="form-group">
<label for="customer_type">Customer Type</label>
<select name="customer_type" id="customer_type" required>
<option value="walk_in" {{ ($billingCustomer['customer_type'] ?? 'walk_in') === 'walk_in' ? 'selected' : '' }}>Walk-in Customer</option>
<option value="registered" {{ ($billingCustomer['customer_type'] ?? '') === 'registered' ? 'selected' : '' }}>Registered Customer</option>
</select>
</div>

<div id="registeredCustomerWrapper" style="display:none;">
<div class="form-group">
<label for="customer_id">Select Customer</label>
<select name="customer_id" id="customer_id">
<option value="">-- Select Customer --</option>
@foreach($customers as $customer)
<option value="{{ $customer->id }}" {{ (string)($billingCustomer['customer_id'] ?? '') === (string)$customer->id ? 'selected' : '' }}>
{{ $customer->customer_name }} ({{ $customer->customer_phone }})
</option>
@endforeach
</select>
</div>
</div>

<div id="walkInCustomerWrapper">
<div class="form-group">
<label for="walk_in_name">Customer Name</label>
<input type="text" name="walk_in_name" id="walk_in_name"
value="{{ $billingCustomer['walk_in_name'] ?? '' }}"
placeholder="Enter customer name">
</div>

<div class="form-group">
<label for="walk_in_phone">Phone Number</label>
<input type="text" name="walk_in_phone" id="walk_in_phone"
value="{{ $billingCustomer['walk_in_phone'] ?? '' }}"
placeholder="Enter customer phone number">
</div>
</div>
</form>

<div class="billing-divider"></div>

<form action="{{ route('billing.addToCart') }}" method="POST">
@csrf
<div class="form-group">
<label for="barcode">Barcode</label>
<input type="text" name="barcode" id="barcode"
placeholder="Scan or enter barcode..." autofocus required>
</div>

<button type="submit" class="primary-action-btn full-width-btn">Add Product</button>
</form>
</div>
</div>

<div class="billing-cart-section">
<div class="table-card">
<div class="table-card-header">
<div>
<h2>Billing Cart</h2>
<p>Review scanned products before generating the bill.</p>
</div>
</div>

<div class="table-wrapper">
<table class="custom-table">
<thead>
<tr>
<th>Product</th>
<th>Barcode</th>
<th>Price</th>
<th>Action</th>
</tr>
</thead>
<tbody>
@forelse($cart as $item)
<tr>
<td>{{ $item['product_name'] }}</td>
<td>{{ $item['barcode'] }}</td>
<td>₹{{ number_format($item['price'],2) }}</td>
<td>
<form action="{{ route('billing.removeItem', $item['product_id']) }}" method="POST" onsubmit="return confirm('Remove this item from cart?')">
@csrf
<button type="submit" class="delete-btn">Remove</button>
</form>
</td>
</tr>
@empty
<tr>
<td colspan="4" class="empty-state">Cart is empty. Scan products to start billing.</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<div class="billing-summary-grid">
<div class="summary-card">
<h3>Total Items</h3>
<p>{{ $totalItems }}</p>
</div>

<div class="summary-card">
<h3>Grand Total</h3>
<p>₹{{ number_format($cartTotal,2) }}</p>
</div>
</div>

<div class="billing-generate-btn-wrap">
<button type="button" id="openBillPreviewBtn" class="primary-action-btn generate-btn">Generate Bill</button>
</div>
</div>
</div>

</div>

<div id="billPreviewModal" class="bill-modal-overlay">
<div class="bill-modal-card">

<div class="bill-modal-header">
<div>
<h2>Bill Preview</h2>
<p>Review all items and payable amount before payment.</p>
</div>
<button type="button" id="closeBillPreviewBtn" class="bill-modal-close-btn">&times;</button>
</div>

<div class="bill-preview-top">
<div class="bill-preview-customer">
<h3>Customer Details</h3>
<p id="previewCustomerType"><strong>Type:</strong> -</p>
<p id="previewCustomerName"><strong>Name:</strong> -</p>
<p id="previewCustomerPhone"><strong>Phone:</strong> -</p>
</div>

<div class="bill-preview-summary-box">
<h3>Bill Summary</h3>
<p><strong>Total Items:</strong> {{ $totalItems }}</p>
<p><strong>Gross Total:</strong> ₹{{ number_format($cartTotal,2) }}</p>
<p class="payable-amount"><strong>Total Payable:</strong> ₹{{ number_format($cartTotal,2) }}</p>
</div>
</div>

<div class="table-wrapper" style="margin-top:20px;">
<table class="custom-table">
<thead>
<tr>
<th>#</th>
<th>Product</th>
<th>Barcode</th>
<th>Price</th>
<th>Qty</th>
<th>Line Total</th>
</tr>
</thead>
<tbody>
@forelse($cart as $index => $item)
<tr>
<td>{{ $index+1 }}</td>
<td>{{ $item['product_name'] }}</td>
<td>{{ $item['barcode'] }}</td>
<td>₹{{ number_format($item['price'],2) }}</td>
<td>{{ $item['quantity'] }}</td>
<td>₹{{ number_format($item['line_total'],2) }}</td>
</tr>
@empty
<tr>
<td colspan="6" class="empty-state">Cart is empty. Add products before generating bill.</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<div class="bill-modal-footer">
<button type="button" id="cancelBillPreviewBtn" class="secondary-action-btn">Close</button>
<button type="submit" form="generateBillForm" class="primary-action-btn">Pay</button>
</div>

</div>
</div>

<script>
const customerType=document.getElementById('customer_type');
const registeredCustomerWrapper=document.getElementById('registeredCustomerWrapper');
const walkInCustomerWrapper=document.getElementById('walkInCustomerWrapper');
const customerId=document.getElementById('customer_id');
const walkInName=document.getElementById('walk_in_name');
const walkInPhone=document.getElementById('walk_in_phone');

const openBillPreviewBtn=document.getElementById('openBillPreviewBtn');
const billPreviewModal=document.getElementById('billPreviewModal');
const closeBillPreviewBtn=document.getElementById('closeBillPreviewBtn');
const cancelBillPreviewBtn=document.getElementById('cancelBillPreviewBtn');

const previewCustomerType=document.getElementById('previewCustomerType');
const previewCustomerName=document.getElementById('previewCustomerName');
const previewCustomerPhone=document.getElementById('previewCustomerPhone');

const totalItems={{ $totalItems }};
let saveTimeout;

function toggleCustomerFields(){
if(customerType.value==='registered'){
registeredCustomerWrapper.style.display='block';
walkInCustomerWrapper.style.display='none';
}else{
registeredCustomerWrapper.style.display='none';
walkInCustomerWrapper.style.display='block';
}
}

function saveCustomerInfo(){
fetch("{{ route('billing.saveCustomerInfo') }}",{
method:'POST',
headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':"{{ csrf_token() }}",
'Accept':'application/json'
},
body:JSON.stringify({
customer_type:customerType.value,
customer_id:customerId?customerId.value:'',
walk_in_name:walkInName?walkInName.value:'',
walk_in_phone:walkInPhone?walkInPhone.value:''
})
}).catch(()=>{});
}

function debounceSaveCustomerInfo(){
clearTimeout(saveTimeout);
saveTimeout=setTimeout(saveCustomerInfo,300);
}

function validateBeforePreview(){
if(totalItems<=0){alert('Cart is empty. Please add products first.');return false;}

if(customerType.value==='registered'){
if(!customerId.value){alert('Please select a registered customer.');return false;}
const txt=customerId.options[customerId.selectedIndex].text;
previewCustomerType.innerHTML='<strong>Type:</strong> Registered Customer';
previewCustomerName.innerHTML='<strong>Customer:</strong> '+txt;
previewCustomerPhone.innerHTML='<strong>Phone:</strong> Saved in selected customer';
}else{
if(!walkInName.value.trim()||!walkInPhone.value.trim()){
alert('For walk-in customer, please enter name and phone number.');
return false;
}
previewCustomerType.innerHTML='<strong>Type:</strong> Walk-in Customer';
previewCustomerName.innerHTML='<strong>Name:</strong> '+walkInName.value;
previewCustomerPhone.innerHTML='<strong>Phone:</strong> '+walkInPhone.value;
}
return true;
}

function openBillPreview(){
if(!validateBeforePreview()) return;
billPreviewModal.classList.add('show');
document.body.style.overflow='hidden';
}
function closeBillPreview(){
billPreviewModal.classList.remove('show');
document.body.style.overflow='auto';
}

customerType.addEventListener('change',()=>{toggleCustomerFields();saveCustomerInfo();});
if(customerId) customerId.addEventListener('change',saveCustomerInfo);
if(walkInName) walkInName.addEventListener('input',debounceSaveCustomerInfo);
if(walkInPhone) walkInPhone.addEventListener('input',debounceSaveCustomerInfo);

openBillPreviewBtn.addEventListener('click',openBillPreview);
closeBillPreviewBtn.addEventListener('click',closeBillPreview);
cancelBillPreviewBtn.addEventListener('click',closeBillPreview);

billPreviewModal.addEventListener('click',function(e){
if(e.target===billPreviewModal) closeBillPreview();
});

toggleCustomerFields();
</script>

@endsection