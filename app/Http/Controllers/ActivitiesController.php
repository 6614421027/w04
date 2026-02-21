<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\Tag;

class activitiesController extends Controller
{
    public function index()
    {
        $activities = Activities ::all();
        return view('activities.index', compact('activities'));
    }
}