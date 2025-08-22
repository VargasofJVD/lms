@extends('layouts.app')

@section('content')
	<h2>Books</h2>
	<a href="{{ route('books.create') }}">Add Book</a>
	<table>
		<thead>
			<tr>
				<th>Title</th><th>Author</th><th>ISBN</th><th>Total</th><th>Available</th><th></th>
			</tr>
		</thead>
		<tbody>
		@foreach ($books as $book)
			<tr>
				<td>{{ $book->title }}</td>
				<td>{{ $book->author }}</td>
				<td>{{ $book->isbn }}</td>
				<td>{{ $book->copies_total }}</td>
				<td>{{ $book->copies_available }}</td>
				<td>
					<a href="{{ route('books.edit',$book) }}">Edit</a>
					<form action="{{ route('books.destroy',$book) }}" method="POST" style="display:inline">
						@csrf @method('DELETE')
						<button type="submit">Delete</button>
					</form>
				</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	{{ $books->links() }}
@endsection
