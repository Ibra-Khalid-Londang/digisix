<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiSix Agency | Solusi Digital Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .team-card {
            border: 1px solid #eaeaea;
            border-radius: 12px;
            padding: 20px 10px;
            background: #fff;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
            height: 100%;
        }
        .team-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transform: translateY(-3px);
        }
        .team-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 12px;
            border: 3px solid #f8f9fa;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .service-card {
            background: #fdfdfd;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 25px 20px;
            height: 100%;
            transition: border-color 0.3s;
        }
        .service-card:hover {
            border-color: #0d6efd;
        }
        .contact-btn {
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
                <span class="text-primary">DigiSix</span> Agency.
            </a>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>