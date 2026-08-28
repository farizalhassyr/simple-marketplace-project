@extends('layouts.app')

@section('content')
	<h2>Products</h2>

	<form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 10px;">
		<input type="text" name="q" value="{{ $search }}" placeholder="Search products..." style="padding: 8px; flex: 1;">
		<button type="submit" class="btn">Search</button>
		@if($search)
			<a href="{{ route('products.index') }}" class="btn btn-secondary">Clear</a>
		@endif
	</form>

	<div class="grid">
		@forelse($products as $product)
			<div class="card">
				<img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
				<h3>{{ $product['name'] }}</h3>
				<p>Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
				<a href="{{ route('products.show', $product['id']) }}" class="btn btn-secondary">Detail</a>
			</div>
		@empty
			<p>No products found.</p>
		@endforelse
	</div>
@endsection