<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $books = Book::latest()->get();
        return view('admin.book.book-list', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::all();
        return view('admin.book.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'authors' => 'required|string|max:255',
                'isbn' => 'required|string|unique:books|max:20',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'quantity' => 'required|integer|min:1',
                'price' => 'required|numeric|min:0',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'publisher' => 'nullable|string|max:255',
                'edition' => 'nullable|string|max:100',
                'pages' => 'nullable|integer|min:1',
            ]);



            $bookData = $validated;
            $bookData['authors'] = $this->cleanAuthorsString($validated['authors']);

            if ($request->hasFile('cover_image')) {
                $file = $request->file('cover_image');
                $extension = $file->getClientOriginalExtension();
                $filename = 'cover_image' . time() . '_' . uniqid() . '.' . $extension;


                if (!file_exists(public_path('uploads/book-covers'))) {
                    mkdir(public_path('uploads/book-covers'), true);
                }


                $file->move(public_path('uploads/book-covers'), $filename);
                $bookData['cover_image'] = $filename;
            }

            Book::create($bookData);


            return redirect()->route('books.book-list')->with('success', 'Book created successfully');
        } catch (Exception $e) {
            // dd($e->getMessage());
        }
    }

    public function cleanAuthorsString(string $authors)
    {

        $authors = preg_replace('/\s*,\s*/', ',', $authors);
        $authors = trim($authors, ', ');

        $authorsArray = explode(',', $authors);
        $authorsArray = array_map(function ($author) {
            return trim(ucwords(strtolower($author)));
        }, $authorsArray);

        return implode(', ', $authorsArray);
    }








    public function list()
    {
        // If you're using dynamic data, you'd fetch it here
        $books = Book::all(); // Optional, for dynamic book list

        return view('admin.books.index', compact('books'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //
        $categories = Category::all();
        return view('admin.book.edit', compact('book', 'categories'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, book $book)
    {
        //
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id . '|max:20',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'publisher' => 'nullable|string|max:255',
            'edition' => 'nullable|string|max:100',
            'pages' => 'nullable|integer|min:1',
        ]);
        $book = Book::find($book->id);
        $book->update($request->all());

        return redirect()->route('books.book-list')->with('success', 'Book updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //this uses model binding
        $book->delete();
        return redirect()->route('books.book-list')->with('success', 'Book deleted successfully');
    }

    public function trashedBooks()
    {
        $trashedBooks = Book::onlyTrashed()->with('category')->orderBy('deleted_at', 'desc')->get();
        return view('admin.books.trash', compact('trashedBooks'));
    }

    public function restore($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);
        $book->restore();
        return redirect()->route('books.book-list')->with('success', 'Book restored successfully');
    }

    public function forceDelete($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);

        if ($book->cover_image && file_exists(public_path('uploads/book_covers/' . $book->cover_image))) {
            unlink(public_path('uploads/book-covers/' . $book->cover_image));
        }
        $book->forceDelete();

        return redirect()->route('books.trash')->with('success', 'Book permanently deleted successfully');
    }
}
