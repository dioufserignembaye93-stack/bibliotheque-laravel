<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with(['book', 'member'])->orderByDesc('loaned_at')->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('last_name')->get();

        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loaned_at' => 'required|date',
        ]);

        Loan::create($data);

        return redirect()->route('loans.index')->with('success', 'Emprunt enregistré !');
    }

    public function show(Loan $loan): View
    {
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan): View
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('last_name')->get();

        return view('loans.edit', compact('loan', 'books', 'members'));
    }

    public function update(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loaned_at' => 'required|date',
        ]);

        $loan->update($data);

        return redirect()->route('loans.index')->with('success', 'Emprunt modifié avec succès !');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Emprunt supprimé avec succès !');
    }

    public function markAsReturned(Loan $loan): RedirectResponse
    {
        $loan->update(['returned_at' => now()]);

        return redirect()->route('loans.index')->with('success', 'Livre rendu !');
    }
}