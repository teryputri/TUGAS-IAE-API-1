<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuoteController extends Controller
{
    public function index()
    {
                // Panggil API quotes
        try {
            $response = Http::withoutVerifying()->get('https://quotes.liupurnomo.com/api/quotes');
            $json = $response->json();

            // Ambil bagian 'data'
            $quotes = $json['data'] ?? [];
            // Pilih 1 quote acak
            $quote = $quotes[array_rand($quotes)];
        } catch (\Exception $e) {
            $quote = [
                'quote' => 'Gagal memuat quote.',
                'author' => 'Sistem',
                'category' => 'Error'
            ];
        }

        return view('quotes.index', compact('quote'));

    }
}