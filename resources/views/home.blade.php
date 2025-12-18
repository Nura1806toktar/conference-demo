@extends('layouts.dashboard')

@section('content')

    <style>
        .hero {
            background: linear-gradient(120deg, #007bff, #6610f2);
            padding: 80px 40px;
            border-radius: 20px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            font-size: 20px;
            opacity: .9;
        }

        .menu-card {
            transition: 0.25s;
            border-radius: 15px;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }

        .menu-icon {
            font-size: 38px;
            margin-bottom: 10px;
        }
    </style>

    <div class="hero mb-5">
        <h1>Университеттік ғылыми конференция</h1>
        <p>Қатысушыларды, баяндамаларды, секцияларды және конференция қызметін басқару панелі</p>
        <a href="/participants" class="btn btn-light btn-lg mt-3">Қатысушылар тізіміне өту</a>
    </div>

    <h3 class="mb-4">Жүйе бөлімдері</h3>

    <div class="row">

        <div class="col-md-3 mb-4">
            <a href="/participants" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">👤</div>
                    <h5>Қатысушылар</h5>
                    <p class="text-muted small">Тізім, қосу, өңдеу</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/reports" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">📄</div>
                    <h5>Баяндамалар</h5>
                    <p class="text-muted small">Баяндамалар басқару</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/sections" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">🏛️</div>
                    <h5>Секциялар</h5>
                    <p class="text-muted small">Секцияларды басқару</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/cities" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">🌍</div>
                    <h5>Қалалар</h5>
                    <p class="text-muted small">Қалалар тізімі</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/report-types" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">📌</div>
                    <h5>Қатысу түрлері</h5>
                    <p class="text-muted small">Бетпе-бет / Сырттай / Онлайн</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/hotels" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">🏨</div>
                    <h5>Қонақ үйлер</h5>
                    <p class="text-muted small">Қонақүй тізімі</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/payments" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">💳</div>
                    <h5>Төлемдер</h5>
                    <p class="text-muted small">Ұйымдастыру жарналары</p>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="/reservations" class="text-decoration-none text-dark">
                <div class="card menu-card p-3 shadow-sm text-center">
                    <div class="menu-icon">🛏️</div>
                    <h5>Қонақүй брондау</h5>
                    <p class="text-muted small">Келу/кету күндері</p>
                </div>
            </a>
        </div>

    </div>

@endsection
