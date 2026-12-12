<?php

namespace App\Http\Controllers;

use App\Models\Position;

// Dibuat oleh: yashawini
class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->get();

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
        ]);
    }
}