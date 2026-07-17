@extends('plantilla')
 
@section('title', 'Create Order')
 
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
 
    <form action="{{ route('orders.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
 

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
        <textarea name="notes">{{ old('notes') }}</textarea>
        <br><br>

        <label>Order Image:</label>
        <br>
 
        <input type="file"
               name="image"
               accept=".jpg,.jpeg,.png,.webp">
 
        <p>
            Allowed formats: JPG, JPEG, PNG and WEBP.
            Maximum size: 2 MB.
        </p>
 
 
        <button type="submit">Save Order</button>
    </form>
 
    <br>
 
    <a href="{{ route('orders.home') }}">Back to orders</a>
 
@endsection