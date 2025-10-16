<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    public function index()
    {
        return "Halo, ini method index dari HaloController!";
    }

    public function sapa($nama)
    {
        return "Halo, $nama! Selamat Datang Di Laravel.";
    }
}
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HaloController;

// Route untuk method index
Route::get('/halo-controller', [HaloController::class, 'index']);

// Route untuk method sapa dengan parameter
Route::get('/halo-controller/{nama}', [HaloController::class, 'sapa']);
