<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Toko Kita')</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: #3498db;
            color: #fff;
            padding: 10px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 24px;
            margin:0;
        }

        nav a, nav form button {
            color: #fff;
            margin-left: 15px;
            text-decoration: none;
            font-weight: bold;
            background: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        nav a:hover, nav form button:hover {
            color: #f0f0f0;
        }

        main {
            flex: 1;
            padding: 20px;
        }

        footer {
            background: #3498db;
            color: #fff;
            text-align: center;
            padding: 15px 0;
        }

        /* Auth card (login/register) */
        .auth-box {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            width: 350px;
            margin: auto;
        }

        .auth-box h2 {
            text-align:center;
            margin-bottom:30px;
            color:#2c3e50;
        }

        .auth-box input, .auth-box select {
            width:100%;
            padding:12px;
            margin-bottom:20px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:15px;
        }

        .auth-box button {
            width:100%;
            padding:12px;
            background:#3498db;
            color:#fff;
            border:none;
            border-radius:6px;
            font-weight:bold;
            cursor:pointer;
            transition:0.2s;
        }

        .auth-box button:hover {
            background:#2980b9;
        }

        .auth-box .error {
            color:red;
            margin-bottom:15px;
            text-align:center;
        }

        .auth-box a {
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#3498db;
            font-weight:bold;
            transition:0.2s;
        }

        .auth-box a:hover {
            color:#2980b9;
        }
    </style>
</head>
<body>
    <header>
        <h1>Toko Kita</h1>
        <nav>
            @auth
                <span>Halo, {{ auth()->user()->nama }}</span>

                @if(auth()->user()->role==='admin')
                    <a href="{{ route('products.index') }}">Produk</a>
                @else
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login.show') }}">Login</a>
                <a href="{{ route('register.show') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Toko Kita. All rights reserved.
    </footer>
</body>
</html>
