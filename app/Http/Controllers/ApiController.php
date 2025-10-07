<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tahun dari input, default 2025
        $tahun = 2025;

        // Ambil data dari API
        $response = Http::get('https://script.google.com/macros/s/AKfycbxTj7WY21RLM8RO6biCeobN5BGAzRUgvfzGxvGJ-Scww6rsgXZWIbK0WSpMjhac5vxs/exec', [
            'tahun' => $tahun
        ]);

        $json = $response->json();
        $data = $json['data'] ?? [];

        return view('laporan', compact('data', 'tahun'));
    }
}
