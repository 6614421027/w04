<?php

namespace App\Http\Controllers;

use App\Models\Communities;
use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\Tag;

class CommunitiesController extends Controller
{
    public function index()
    {
        $communities = Communities ::all();
        return view('communities.index', compact('communities'));
    }
}