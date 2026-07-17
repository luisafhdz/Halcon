@extends('plantilla')

@section('title', 'Order Details')

@section('content')

    <h2>Order Details</h2>

    <p><strong>ID:</strong> {{ $order->id }}</p>

    <p><strong>Invoice Number:</strong> {{ $order->invoice_number }}</p>

    <p><strong>Customer Number:</strong> {{ $order->customer_number }}</p>

    <p><strong>Customer Name:</strong> {{ $order->customer_name }}</p>
    
    <p><strong>Fiscal data:</strong> {{ $order->fiscal_data }}</p>

    <p><strong>Address:</strong> {{ $order->address }}</p>

    <p><strong>Status:</strong> {{ $order->status }}</p>

    <p><strong>Price:</strong> {{ $order->price }}</p>

    <p><strong>Notes:</strong> {{ $order->notes }}</p>



    <p>
        <strong>Image:</strong>
    </p>

     @if($order->image)
 
        <img
            src="{{ asset('storage/' . $order->image) }}"
            alt="{{ $order->name }}"
            width="300"
        >
 
    @else
 
        <p>This order does not have an image.</p>
 
    @endif
 
    <br><br>
 
    <a href="{{ route('orders.edit', $order) }}">
        Edit Order
    </a>
 
    <br><br>

    {{ route('orders.home') }}Back to List</a>

@endsection