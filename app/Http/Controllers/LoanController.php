<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanController extends Controller
{
	public function index()
	{
		$loans = Loan::with(['book','member'])->orderByDesc('id')->paginate(10);
		return view('loans.index', compact('loans'));
	}

	public function create()
	{
		$books = Book::orderBy('title')->get();
		$members = Member::orderBy('name')->get();
		return view('loans.create', compact('books','members'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'book_id' => ['required','exists:books,id'],
			'member_id' => ['required','exists:members,id'],
			'borrowed_at' => ['required','date'],
			'due_at' => ['required','date','after_or_equal:borrowed_at'],
		]);

		$book = Book::findOrFail($validated['book_id']);
		if ($book->copies_available < 1) {
			return back()->withErrors(['book_id' => 'No available copies.'])->withInput();
		}

		$loan = Loan::create($validated);
		$book->decrement('copies_available');

		return redirect()->route('loans.index')->with('status', 'Loan created');
	}

	public function returnBook(Loan $loan)
	{
		if ($loan->returned_at) {
			return back()->with('status', 'Already returned');
		}
		$loan->update(['returned_at' => now()->toDateString()]);
		$loan->book()->update(['copies_available' => \DB::raw('copies_available + 1')]);
		return redirect()->route('loans.index')->with('status', 'Book returned');
	}
}
