@extends('layouts.app')

@section('content')
	<h2>New Loan</h2>
	<form method="POST" action="{{ route('loans.store') }}">
		@csrf
		<label>Book
			<select name="book_id" required>
				@foreach($books as $book)
					<option value="{{ $book->id }}">{{ $book->title }} ({{ $book->copies_available }} available)</option>
				@endforeach
			</select>
		</label>
		<label>Member
			<select name="member_id" required>
				@foreach($members as $member)
					<option value="{{ $member->id }}">{{ $member->name }}</option>
				@endforeach
			</select>
		</label>
		<label>Borrowed At<input type="date" name="borrowed_at" value="{{ now()->toDateString() }}" required></label>
		<label>Due At<input type="date" name="due_at" value="{{ now()->addDays(14)->toDateString() }}" required></label>
		<button type="submit">Create</button>
	</form>
@endsection
