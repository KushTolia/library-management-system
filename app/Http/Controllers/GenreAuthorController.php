<?php

namespace App\Http\Controllers;

class GenreAuthorController extends Controller
{
    /**
     * Display the main landing page for managing genres and authors.
     */
    public function index()
    {
        return view('genre_author.index');
    }
}