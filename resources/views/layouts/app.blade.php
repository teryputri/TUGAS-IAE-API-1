<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes Inspiratif</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #ff9eb5, #fff5e1);
            color: #4a2c2a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            transition: background 1s ease-in-out;
        }

        .quote {
            font-size: 2rem;
            font-weight: 500;
            max-width: 800px;
            margin-bottom: 1.5rem;
            line-height: 1.5;
            color: #3c2a2a;
        }

        .author {
            font-size: 1.2rem;
            font-style: italic;
            margin-bottom: 0.3rem;
            color: #5c3d3d;
        }

        .category {
            font-size: 0.9rem;
            letter-spacing: 2px;
            opacity: 0.8;
            text-transform: uppercase;
            color: #7a5a5a;
        }

        .button {
            margin-top: 2rem;
            background-color: #ffb6c1;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            color: #4a2c2a;
            font-size: 1rem;
            cursor: pointer;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(255, 182, 193, 0.4);
            transition: all 0.3s ease-in-out;
        }

        .button:hover {
            background-color: #ffc6d1;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="quote">“{{ $quote['quote'] ?? $quote['text'] ?? 'Tidak ada quote' }}”</div>
    <div class="author">— {{ $quote['author'] ?? 'Anonim' }}</div>
    <div class="category">{{ $quote['category'] ?? 'INSPIRASI' }}</div>

    <form action="/" method="GET">
        <button type="submit" class="button">Inspirasi Lainnya</button>
    </form>
</body>
</html>
