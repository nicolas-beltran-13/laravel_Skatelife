{{-- resources/views/layouts/auth.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkateLife')</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIQ0EAf7NKvvWTIJ8KsVw-ZH_DUfGFRqUuYz1FzJPJ0AzfueBro8MfA6Wuz34dK4g1PQc&usqp=CAU') no-repeat center center fixed;
            background-size: cover;
            color: #fff;    
             max-width: 700px;  
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 20px #ff6600;
            margin: auto;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.7);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .container {
            width: 90%;
            max-width: 700px;
            background: rgba(20, 20, 20, 0.9);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 20px #ff6600;
        }

        h2 {
            text-align: center;
            color: #ff6600; /* Naranja neón */
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 8px #ff6600;
        }

        form label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #ff8533; /* Naranja claro */
            text-shadow: 0 0 6px #ff6600;
        }

        form input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 2px solid #ff6600;
            font-size: 15px;
            background: #111;
            color: #fff;
            box-sizing: border-box;
        }

        form input:focus {
            outline: none;
            border-color: #ffaa33;
            box-shadow: 0 0 8px #ffaa33;
        }

        form select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 2px solid #ff6600;
            font-size: 15px;
            background: #111;
            color: #fff;
            box-sizing: border-box;
        }

        form select:focus {
            outline: none;
            border-color: #ffaa33;
            box-shadow: 0 0 8px #ffaa33;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #ff6600, #ffaa33);
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            color: #111;
            transition: 0.3s ease;
            text-shadow: 0 0 6px #fff;
        }

        button:hover {
            background: linear-gradient(90deg, #ffaa33, #ff6600);
            transform: scale(1.05);
            box-shadow: 0 0 12px #ff6600;
        }

        hr {
            margin: 30px 0;
            border: 1px solid #444;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 6px;
            border-left: 4px solid #ff6600;
            color: #fff;
            text-shadow: 0 0 5px #ff6600;
        }

        ul li:hover {
            background: rgba(255, 102, 0, 0.1);
            transform: translateX(5px);
            transition: 0.2s;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>