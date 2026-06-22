<?php

namespace App\Http\Controllers;

use App\Models\Show;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function index()
    {
        $shows = Show::with(['seasons', 'episodes'])->get();
        return view('all-shows', compact('shows'));
    }
    public function show(string $slug)
    {
        $show = Show::where('slug', '=', $slug, null)->firstOrFail();

        return view('show', compact('show'));
    }
}
