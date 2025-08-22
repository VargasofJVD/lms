<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$books = Book::orderBy('title')->paginate(10);
		return view('books.index', compact('books'));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return view('books.create');
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => ['required','string','max:255'],
			'author' => ['nullable','string','max:255'],
			'isbn' => ['nullable','string','max:50','unique:books,isbn'],
			'copies_total' => ['required','integer','min:1'],
		]);

		$validated['copies_available'] = $validated['copies_total'];
		Book::create($validated);
		return redirect()->route('books.index')->with('status', 'Book created');
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Book $book)
	{
		return view('books.show', compact('book'));
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Book $book)
	{
		return view('books.edit', compact('book'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Book $book)
	{
		$validated = $request->validate([
			'title' => ['required','string','max:255'],
			'author' => ['nullable','string','max:255'],
			'isbn' => ['nullable','string','max:50','unique:books,isbn,'.$book->id],
			'copies_total' => ['required','integer','min:1'],
		]);

		// Adjust available copies if total changed
		$delta = $validated['copies_total'] - $book->copies_total;
		$book->fill($validated);
		$book->copies_available = max(0, $book->copies_available + $delta);
		$book->save();

		return redirect()->route('books.index')->with('status', 'Book updated');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Book $book)
	{
		$book->delete();
		return redirect()->route('books.index')->with('status', 'Book deleted');
	}
}
