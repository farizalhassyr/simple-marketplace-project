<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laravel Mock Store</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f8f9fa; }
		nav { margin-bottom: 20px; padding: 10px; background: #fff; border-bottom: 1px solid #ddd; display: flex; gap: 15px; }
		.container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
		.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-top: 15px; }
		.card { border: 1px solid #e0e0e0; border-radius: 6px; padding: 15px; background: #fff; text-align: center; }
		.card img { max-width: 100%; border-radius: 4px; }
		.btn { padding: 8px 12px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; display: inline-block; }
		.btn-secondary { background: #6c757d; }
		.btn-danger { background: #dc3545; }
		table { width: 100%; border-collapse: collapse; margin-top: 15px; }
		th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
		th { background: #f1f1f1; }
		.form-group { margin-bottom: 15px; }
		.form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
		.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; }
	</style>
</head>
<body>

	<div class="container">
		<nav>
			<a href="{{ route('products.index') }}"><strong>Mock Store</strong></a>
			<a href="{{ route('cart.index') }}">Cart ({{ count(session('cart', [])) }})</a>
			<a href="{{ route('transactions.index') }}">Transaction History</a>
		</nav>

		@if(session('success'))
			<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
				{{ session('success') }}
			</div>
		@endif

		@yield('content')
	</div>

</body>
</html>