<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\Tag;

class GalleryController extends Controller
{
    public function index()
    {
        $gallery = Gallery ::all();
        return view('gallery.index', compact('gallery'));
    }
}