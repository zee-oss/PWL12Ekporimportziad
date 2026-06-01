<?php

namespace App\Http\Controllers;

use App\Exports\BookExport;
use App\Imports\Bookimport;
use App\Models\Book;
use App\Models\Bookshelf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BookController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $books = Book::when($search, function ($query, $search) {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('author', 'like', "%{$search}%");
    })->get();

    return view('books.index', compact('books'));
}
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:100',
            'author' => 'required|max:100',
            'year' => 'required|integer|digits:4|min:1900|max:'.(date('Y')),
            'publisher' => 'required|max:100',
            'city' => 'required|max:100',
            'cover' => 'required|image',
            'bookshelf_id' => 'required',
            'category' => $request->category
        ]);

        if($request->hasFile('cover'))
        {
            $path = $request->file('cover')->storeAs(
                'cover_buku/',
                'cover_buku_'.time(). '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        $notification = array(
            'message' => 'Data Berhasil diSimpan',
            'alert-type' => 'success'
        );

        if($request->save)
        {
            return redirect()->route('book.index')->with($notification);
        }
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
    public function edit(string $id)
    {
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.update', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:'.(date('Y')),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'required|image',
            'bookshelf_id' => 'required',
        ]);

        $book = Book::find($id);
        if($request->hasFile('cover'))
        {
            if($book->cover != null)
            {
                Storage::delete('storage/cover_buku/'. $book->cover);
            }
            $path = $request->file('cover')->storeAs(
                'cover_buku/',
                'cover_buku_'.time(). '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::where('id', $id)->update($validated);

        $notification = array(
            'message' => 'Data Berhasil diSimpan',
            'alert-type' => 'success'
        );

        if($request->save)
        {
            return redirect()->route('book.index')->with($notification);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        Storage::delete('public/cover_buku/'.$book->cover);
            
        $book->delete();

        $notification = array(
            'message' => 'Data buku berhasil dihapus',
            'alert-type' => 'success'
        );

        return redirect()->route('book.index')->with($notification);

    }

    public function print()
    {
        $data['books'] = Book::all();
        $pdf = Pdf::loadView('books.print', $data);
        return $pdf->stream('data_buku.pdf');
    }

    public function export()
    {
        return Excel::download(new BookExport, 'data-buku.xlsx');
    }

    public function import(Request $req)
    {
        $req->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new Bookimport, $req->file('file'));

        $notification = array(
            'message' => 'Import data Sukses',
            'alert-type' => 'success'
        );

        return redirect()->route('book.index')->with($notification);
    }
    
}
