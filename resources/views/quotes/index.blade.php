@extends('layouts.app')

@section('title', 'Koleksi Quotes Inspiratif')
@section('header', 'Koleksi Quotes Inspiratif')

@section('content')
    <a href="{{ route('quotes.index') }}"
       style="display:inline-block;background-color:#3f51b5;color:white;padding:8px 14px;
              text-decoration:none;border-radius:5px;margin-bottom:15px;">
        🔄 Refresh
    </a>

    @if (!empty($quotes))
        @foreach ($quotes as $quote)
            <div style="border-bottom:1px solid #ddd;padding:15px 0;">
                <p style="font-size:18px;color:#333;">“{{ $quote['text'] ?? '-' }}”</p>
                <p style="text-align:right;color:#666;font-style:italic;margin-top:5px;">
                    — {{ $quote['author'] ?? 'Anonim' }}
                </p>
            </div>
        @endforeach
    @else
        <p>Tidak ada data quote untuk ditampilkan.</p>
    @endif
@endsection
