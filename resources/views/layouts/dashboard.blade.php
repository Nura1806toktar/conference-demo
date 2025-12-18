<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Конференция жүйесі</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
            font-family: 'Segoe UI', sans-serif;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #1f2937;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            color: white;
        }

        .sidebar .logo {
            font-size: 22px;
            text-align: center;
            font-weight: bold;
            padding-bottom: 20px;
        }

        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 12px 25px;
            text-decoration: none;
            font-size: 16px;
            transition: .20s;
        }

        .sidebar a:hover {
            background: #374151;
            color: #fff;
            padding-left: 35px;
        }

        /* --- HEADER --- */
        .main-header {
            margin-left: 260px;
            height: 70px;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            padding: 0 30px;
            font-size: 20px;
            font-weight: 500;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Cards hover effect */
        .card {
            border-radius: 15px !important;
        }
        .card:hover {
            transform: translateY(-5px);
            transition: .25s;
            box-shadow: 0 0 25px rgba(0,0,0,0.12);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">Конференция</div>

    <a href="{{ route('home') }}">🏠 Басты бет</a>
    <a href="/participants">👤 Қатысушылар</a>
    <a href="/reports">📄 Баяндамалар</a>
    <a href="/sections">🏛️ Секциялар</a>
    <a href="/cities">🌍 Қалалар</a>
    <a href="/report-types">📌 Қатысу түрлері</a>
    <a href="/hotels">🏨 Қонақ үйлер</a>
    <a href="/payments">💳 Төлемдер</a>
    <a href="/reservations">🛏️ Брондау</a>

</div>

<!-- HEADER -->
<!-- HEADER -->
<div class="main-header">
    Талыпов Нұржан
</div>


<!-- MAIN CONTENT -->
<div class="main-content">
    @yield('content')
</div>

</body>
</html>
