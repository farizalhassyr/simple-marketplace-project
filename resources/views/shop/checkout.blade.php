@extends('layouts.app')

@section('content')
	<h2>Checkout</h2>

	<form action="{{ route('checkout.process') }}" method="POST">
		@csrf
		<div class="form-group">
			<label>Full Name</label>
			<input type="text" name="name" required placeholder="John Doe">
		</div>

		<div class="form-group">
			<label>Shipping Address</label>
			<textarea name="address" rows="3" required placeholder="Street name, City, Zip Code"></textarea>
		</div>

		<div class="form-group">
			<label>Shipping Courier</label>
			<select name="courier">
				<option value="JNE Express (Rp 20.000)">JNE Express (Rp 20.000)</option>
				<option value="J&T Express (Rp 18.000)">J&T Express (Rp 18.000)</option>
				<option value="Sicepat (Rp 15.000)">Sicepat (Rp 15.000)</option>
			</select>
		</div>

		<div class="form-group">
			<label>Payment Method</label>
			<select name="payment_method">
				<option value="Bank Transfer (BCA)">Bank Transfer (BCA)</option>
				<option value="E-Wallet (GoPay/OVO)">E-Wallet (GoPay/OVO)</option>
				<option value="Credit Card">Credit Card</option>
			</select>
		</div>

		<button type="submit" class="btn">Buy & Pay Now</button>
	</form>
@endsection