@extends('layouts.app')

@section('content')
	<h2>Transaction Detail</h2>

	<div style="border: 1px solid #ccc; padding: 15px; border-radius: 6px;">
		<p><strong>Transaction ID:</strong> {{ $transaction['id'] }}</p>
		<p><strong>Date:</strong> {{ $transaction['date'] }}</p>
		<hr>
		<p><strong>Customer Name:</strong> {{ $transaction['customer']['name'] }}</p>
		<p><strong>Shipping Address:</strong> {{ $transaction['customer']['address'] }}</p>
		<p><strong>Courier:</strong> {{ $transaction['customer']['courier'] }}</p>
		<p><strong>Payment Method:</strong> {{ $transaction['customer']['payment_method'] }}</p>
		<hr>

		<h4>Ordered Items:</h4>
		<ul>
			@foreach($transaction['items'] as $item)
				<li>{{ $item['name'] }} (x{{ $item['quantity'] }}) - Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</li>
			@endforeach
		</ul>

		<h3>Total Paid: Rp {{ number_format($transaction['total'], 0, ',', '.') }}</h3>
	</div>

	<br>
	<a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back to History</a>
@endsection