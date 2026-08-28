@extends('layouts.app')

@section('content')
	<div style="display: flex; gap: 20px;">
		<img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" style="width: 300px; height: 200px;">
		<div>
			<h2>{{ $product['name'] }}</h2>
			<p><strong>Category:</strong> {{ $product['category'] }}</p>
			<p><strong>Price:</strong> Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
			<p>{{ $product['description'] }}</p>

			<form action="{{ route('cart.add', $product['id']) }}" method="POST">
				@csrf
				<label for="quantity">Quantity:</label>
				<input type="number" name="quantity" value="1" min="1" style="width: 60px; padding: 5px;">
				<br><br>
				<button type="submit" class="btn">Add to Cart</button>
			</form>
		</div>
	</div>
@endsection