<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>2Tak-Ori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-ocean { 
            background: linear-gradient(135deg, #03045e, #0077b6);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .nav-ocean img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
    </style>
</head>
<body>
<nav class="nav-ocean text-white py-3">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="/" class="text-white text-decoration-none d-flex align-items-center">
            <img src="{{ asset('images/logo.png.jpg') }}" alt="Logo 2TAK-ORI" class="me-2 rounded">
            <strong>2TAK-ORI</strong>
        </a>
        <span class="float-end d-flex align-items-center gap-3">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf <button class="btn btn-sm btn-light">Logout</button>
                </form>
            @endauth
        </span>
    </div>
</nav>

@if($errors->any())
<div class="alert alert-danger m-2">@foreach($errors->all() as $e) {{ $e }}<br> @endforeach</div>
@endif
@if(session('success'))
<div class="alert alert-success m-2">{{ session('success') }}</div>
@endif

@yield('content')
</body>
</html>