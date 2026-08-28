@extends('layouts.app')

@section('content')
	<h2>Shopping Cart</h2>

	@if(empty($cart))
		<p>Your cart is empty. <a href="{{ route('products.index') }}">Shop now</a></p>
	@else
		<table>
			<thead>
				<tr>
					<th>Product</th>
					<th>Price</th>
					<th>Quantity</th>
					<th>Total</th>
				</tr>
			</thead>
			<tbody>
				@php $total = 0; @endphp
				@foreach($cart as $id => $item)
					@php 
						$subtotal = $item['price'] * $item['quantity'];
						$total += $subtotal;
					@endphp
					<tr>
						<td>{{ $item['name'] }}</td>
						<td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
						<td style="display: flex; gap: 5px; align-items: center;">
							<form action="{{ route('cart.update', $id) }}" method="POST">
								@csrf
								<input type="hidden" name="action" value="decrease">
								<button type="submit" class="btn btn-secondary" style="padding: 2px 8px;">-</button>
							</form>
							<span>{{ $item['quantity'] }}</span>
							<form action="{{ route('cart.update', $id) }}" method="POST">
								@csrf
								<input type="hidden" name="action" value="increase">
								<button type="submit" class="btn btn-secondary" style="padding: 2px 8px;">+</button>
							</form>
						</td>
						<td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
					</tr>
				@endforeach
			</tbody>
		</table>

		<h3 style="text-align: right;">Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>

		<div style="text-align: right; margin-top: 15px;">
			<a href="{{ route('checkout.index') }}" class="btn">Proceed to Checkout</a>
		</div>
	@endif
@endsection