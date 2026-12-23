
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Platform Donasi')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #2563eb;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
        }

        button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

<header>
    <h2>Platform Donasi</h2>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin') }}">Admin</a>
        @elseif (Auth::user()->role === 'campaigner')
            <a href="{{ route('campaigner') }}">Campaigner</a>
        @elseif (Auth::user()->role === 'donatur')
            <a href="{{ route('donatur') }}">Donatur</a>
        @elseif (Auth::user()->role === 'relawan')
            <a href="{{ route('relawan') }}">Relawan</a>
        @endif

        <form action="{{ route('logout') }}" method="POST"
              style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Platform Donasi dan Relawan
</footer>

</body>
</html>
