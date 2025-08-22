@extends('layouts.app')

@section('content')
	<h2>Edit Book</h2>
	<form method="POST" action="{{ route('books.update',$book) }}">
		@csrf @method('PUT')
		<label>Title<input name="title" value="{{ old('title',$book->title) }}" required></label>
		<label>Author<input name="author" value="{{ old('author',$book->author) }}"></label>
		<label>ISBN<input name="isbn" value="{{ old('isbn',$book->isbn) }}"></label>
		<label>Total Copies<input type="number" name="copies_total" min="1" value="{{ old('copies_total',$book->copies_total) }}" required></label>
		<button type="submit">Update</button>
	</form>
@endsection
