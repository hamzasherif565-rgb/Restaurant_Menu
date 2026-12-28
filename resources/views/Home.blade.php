
<!DOCTYPE html>

<html lang="en">



<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Restaurant Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">


    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Restaurant Menu
            </a>

            <div>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-success">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Register
                    </a>
                @endauth

            </div>

        </div>
    </nav>

    <div class="container mt-5">

        <h1 class="text-center mb-4">Our Restaurant Menu</h1>

        <div class="row">

            @forelse($meals as $meal)
                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $meal->name }}
                            </h5>

                            <p class="card-text">
                                Category:
                                {{ $meal->category->title }}
                            </p>

                            <h6 class="text-success">
                                Price: {{ $meal->price }} EGP
                            </h6>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center">

                    <h4>No Meals Available Currently</h4>

                </div>
            @endforelse

        </div>

    </div>


</body>

</html>
