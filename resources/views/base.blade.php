<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- resources/views/layouts/app.blade.php -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <title> @yield('title')</title>

    <style>
        .card-equal-height {
            display: flex;
            flex-direction: column;
        }
        .card-equal-height .card-body {
            flex-grow: 1;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://images.unsplash.com/photo-1545231027-637d2f6210f8?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1035&q=80" alt="Logo" width="30" height="30" class="d-inline-block align-text-top">
                App Logo
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                @guest()<a   href="{{ route('auth.login.submit') }}" > Login </a>@endguest
                @auth()
                    {{ Auth::user()->name }}

                    <form class="nav-items"  action="{{ route('auth.logout') }}" method="post">
                        @method("delete")
                        @csrf
                        <button  class="nav-lnk"> Se Deconnecter </button>
                    </form>

                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.property.create') }}">Formulaire</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>


                    </ul>
                @endauth
            </div>
        </div>
    </nav>

<div class="container">

    @if(session('success'))

  <div class="alert alert-success">

      {{ session('success') }}
  </div>

    @endif
    @yield('content')

</div>


</body>
</html>



