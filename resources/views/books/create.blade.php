@extends('layouts.app')

@section('content')
	<h2>New Book</h2>
	<form method="POST" action="{{ route('books.store') }}">
		@csrf
		<label>Title<input name="title" value="{{ old('title') }}" required></label>
		<label>Author<input name="author" value="{{ old('author') }}"></label>
		<label>ISBN<input name="isbn" value="{{ old('isbn') }}"></label>
		<label>Total Copies<input type="number" name="copies_total" min="1" value="{{ old('copies_total',1) }}" required></label>
		<button type="submit">Save</button>
	</form>
@endsection
