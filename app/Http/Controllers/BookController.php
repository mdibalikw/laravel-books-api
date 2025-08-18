<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return Book::all();
    }
    
    public function getById(Book $book)
    {
    // Kalau tidak ketemu, Laravel otomatis return 404
    return response()->json($book, 200);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|integer'
        ]);

        return Book::create($request->all());
    }

    public function show(Book $book)
    {
        return $book;
    }

      public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'  => 'string|max:255',
            'author' => 'string|max:255',
            'year'   => 'integer'
        ]);

        $book->update($request->all());

        return response()->json($book, 200);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['message' => 'Buku dihapus']);
    }
}
