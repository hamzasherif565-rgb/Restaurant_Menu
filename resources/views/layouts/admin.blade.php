 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Restaurant System
            </a>

            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('admin.categories.index') }}">
                    Categories
                </a>

                <a class="nav-link" href="{{ route('admin.meals.index') }}">
                    Meals
                </a>

                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </nav>

    <main class="container mt-4">

        @yield('content')

    </main>

</body>
</html>
