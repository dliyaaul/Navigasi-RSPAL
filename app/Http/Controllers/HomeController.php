<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with('rooms')->orderBy('name', 'asc')->get();
        $rooms = Room::with('category:id,name')->get(['id', 'name', 'maps_url', 'category_id']);
        return view('home', compact('categories', 'rooms'));
    }
}
