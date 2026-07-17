@extends('plantilla')
 
@section('title', 'Orders')
 
@section('content')
 
    <h2>Orders List</h2>
 
    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <a href="{{ route('orders.create') }}">Add New Order</a>
   
 
    <br><br>
 
    @if($orders->count() > 0)
 
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Invoice Number</th>
                <th>Customer Number</th>
                <th>Customer Name</th>
                <th>Fiscal data</th>
                <th>Address</th>
                <th>Status</th>
                <th>Price</th>
                <th>Notes</th>
            </tr>
 
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>
                        @if($order->image)
 
                            <img
                                src="{{ asset('storage/' . $order->image) }}"
                                alt="{{ $order->name }}"
                                width="100"
                            >
 
                        @else
 
                            No image
 
                        @endif
                    </td>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->customer_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->fiscal_data }}</td>
                    <td>{{ $order->address }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->price }}</td>
                    <td>{{ $order->notes }}</td>
                    <td>
                         <a href="{{ route('orders.show', $order) }}">View</a>
                         <a href="{{ route('orders.edit', $order) }}">Editar</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
 
                            <button type="submit">
                                Delete
                            </button>
                        </form>
 

                    </td>
                </tr>
            @endforeach
 
        </table>
 
    @else
 
        <p>No orders found.</p>
 
    @endif
 
@endsection