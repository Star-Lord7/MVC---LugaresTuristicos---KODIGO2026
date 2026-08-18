<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Turismo El Salvador')</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
        }

        nav {
            background: #166534;
            padding: 18px 40px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 25px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        h1 {
            margin-bottom: 10px;
            color: #166534;
        }

        .descripcion {
            margin-bottom: 30px;
            color: #555;
        }

        .lugares {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #166534;
            margin-bottom: 15px;
        }

        .card p {
            margin-bottom: 10px;
        }

        .boton {
            display: inline-block;
            background: #166534;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .boton:hover {
            background: #14532d;
        }

        .detalle {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .detalle p {
            margin: 12px 0;
        }

        form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 600px;
        }

        .campo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        button {
            background: #166534;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .exito {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error {
            color: #dc2626;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('lugares.index') }}">Destinos turísticos</a>
    <a href="{{ route('contacto') }}">Contacto</a>
</nav>

<main>
    @yield('content')
</main>

</body>
</html>