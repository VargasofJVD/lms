@extends('layouts.app')

@section('content')
	<h2>Loans</h2>
	<a href="{{ route('loans.create') }}">New Loan</a>
	<table>
		<thead>
		<tr><th>Book</th><th>Member</th><th>Borrowed</th><th>Due</th><th>Returned</th><th></th></tr>
		</thead>
		<tbody>
		@foreach($loans as $loan)
			<tr>
				<td>{{ $loan->book->title }}</td>
				<td>{{ $loan->member->name }}</td>
				<td>{{ $loan->borrowed_at->format('Y-m-d') }}</td>
				<td>{{ $loan->due_at->format('Y-m-d') }}</td>
				<td>{{ $loan->returned_at ? $loan->returned_at->format('Y-m-d') : '-' }}</td>
				<td>
					@if(!$loan->returned_at)
						<form method="POST" action="{{ route('loans.return',$loan) }}">
							@csrf
							<button type="submit">Return</button>
						</form>
					@endif
				</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	{{ $loans->links() }}
@endsection
