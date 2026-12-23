<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $events = Event::withMin('tikets', 'harga')
            ->when($request->kategori, fn ($q, $id) => $q->where('kategori_id', $id))
            ->get();

        return view('home', compact('events', 'categories'));
    }
}