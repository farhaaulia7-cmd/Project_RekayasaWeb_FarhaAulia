<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Skincare Korea</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-container">
        <nav class="navbar">
            <div class="logo">Admin Panel</div>

            <div class="nav-menu">
                <a class="nav-link" href="{{ route('admin.home') }}">Home</a>
                <a class="nav-link" href="{{ route('admin.gallery.index') }}">Gallery</a>
                <a class="nav-link" href="{{ route('admin.profile.index') }}">Profile</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </nav>

        <div class="admin-main">
            <header class="admin-header">
                <h2>Dashboard</h2>
                <p>Halo, {{ session('name') }}</p>
            </header>

            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>