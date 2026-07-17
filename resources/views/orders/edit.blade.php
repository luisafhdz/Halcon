@extends('plantilla')
 
@section('title', 'Edit Order')
 
@section('content')
 
    <h2>Create Order</h2>
 
    @if($errors->any())
        <div style="color: red;">
            <p>Please check the following errors:</p>
 
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
 
    <form action="{{ route('orders.update', $order) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
 

        <label>Invoice number:</label>
        <br>
        <input type="text" name="invoice_number" value="{{ old('invoice_number') }}">
        <br><br>

        <label>Customer number:</label>
        <br>
        <input type="text" name="customer_number" value="{{ old('customer_number') }}">
        <br><br>
 
        <label>Customer name:</label>
        <br>
        <input type="text" name="customer_name" value="{{ old('customer_name') }}">
        <br><br>

        <label>Fiscal data:</label>
        <br>
        <input type="text" name="fiscal_data" value="{{ old('fiscal_data') }}">
        <br><br>

        <label>Address:</label>
        <br>
        <input type="text" name="address" value="{{ old('address') }}">
        <br><br>
 
        <label>Status:</label>
        <br>
        <input type="text" name="status" value="{{ old('status') }}">
        <br><br>
 
        <label>Price:</label>
        <br>
        <input type="number" name="price" value="{{ old('price') }}">
        <br><br>
 
        <label>Notes:</label>
        <br>
        <textarea name="notes">{{ old('notes', $order->notes) }}</textarea>
        <br><br>

        <label>Current Image:</label>
        <br>
        
        @if($order->image)
        
                    <img
                        src="{{ asset('storage/' . $order->image) }}"
                        alt="{{ $order->name }}"
                        width="200"
                    >
        
                @else
        
                    <p>This order does not have an image.</p>
        
                @endif
        
                <br><br>
        
                <label>New Image:</label>
                <br>
        
                <input
                    type="file"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >
        
                <p>
                    Leave this field empty if you do not want to change the current image.
                </p>

        <button type="submit">Save Order</button>
    </form>
 
    <br>
 
    <a href="{{ route('orders.home') }}">Back to orders</a>
 
@endsection