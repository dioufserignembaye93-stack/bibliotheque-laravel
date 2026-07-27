<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with('author')->orderBy('title')->paginate(10);

        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        $authors = Author::orderBy('last_name')->get();

        return view('books.create', compact('authors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:2100',
            'author_id' => 'required|exists:authors,id',
        ]);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Livre créé avec succès !');
    }

    public function show(Book $book): View
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $authors = Author::orderBy('last_name')->get();

        return view('books.edit', compact('book', 'authors'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:2100',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Livre modifié avec succès !');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livre supprimé avec succès !');
    }
}