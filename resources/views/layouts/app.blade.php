
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title' , 'Student Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>

   
<div class="container">
    <a class="navbar-brand" href="{{ route('mahasiswa.index') }}">Student Management</a>

    <div class="navbar-nav">
        <a class="nav-link" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
    </div>

    @auth
        <div class="navbar-nav ms-auto align-items-center">
            <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    @endauth
</div>


    <main class="container mt-4">
        @yield('content')
    </main>

    <footer class="container mt-4 mb-4">
        <hr>
        <small class="text-muted">&copy; 2026 Pratikum Program Web - Laravel 13</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>
</html>
