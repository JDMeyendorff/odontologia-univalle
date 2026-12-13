<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Panel') - Odontología Univalle</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        header {
            background: white;
            padding: 18px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        header strong {
            color: #0f766e;
            font-size: 18px;
        }

        header form {
            margin: 0;
        }

        button {
            padding: 10px 16px;
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        main {
            width: min(1000px, 90%);
            margin: 40px auto;
        }

        .panel {
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        .role {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #ccfbf1;
            color: #115e59;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <header>
        <strong>Odontología Univalle</strong>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">
                Cerrar sesión
            </button>
        </form>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>