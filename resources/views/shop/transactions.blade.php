@extends('layouts.app')

@section('content')
	<h2>Transaction History</h2>

	@if(empty($transactions))
		<p>No transaction history found.</p>
	@else
		<table>
			<thead>
				<tr>
					<th>Transaction ID</th>
					<th>Date</th>
					<th>Total</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				@foreach($transactions as $trx)
					<tr>
						<td>{{ $trx['id'] }}</td>
						<td>{{ $trx['date'] }}</td>
						<td>Rp {{ number_format($trx['total'], 0, ',', '.') }}</td>
						<td>
							<a href="{{ route('transactions.show', $trx['id']) }}" class="btn btn-secondary" style="padding: 4px 8px;">View Detail</a>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	@endif
@endsection