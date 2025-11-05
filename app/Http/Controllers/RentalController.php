<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function create()
    {
        $books = Book::all();
        return view('rentals.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        Rental::create($request->all());
        return redirect()->route('rentals.create')->with('success', 'Peminjaman berhasil disimpan!');
    }
}
