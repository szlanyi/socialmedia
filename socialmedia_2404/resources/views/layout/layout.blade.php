<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <title>Twatter</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header class="p-3 border-bottom bg-light shadow-sm">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-dark text-decoration-none">
                    <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap">
                        <use xlink:href="#bootstrap"></use>
                    </svg>
                    <span class="fs-5 fw-semibold">StackOverflowed</span>
                </a>

                <ul class="nav col-12 col-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="/" class="nav-link px-3 text-dark"><i class="bi bi-house me-1"></i>Home</a></li>
                    @auth
                        <li><a href="{{ route('followed') }}" class="nav-link px-3 text-dark"><i class="bi bi-people-fill me-1"></i>Friends</a>
                        </li>
                    @endauth
                    @can('isAdmin')
                        <li><a href="{{ route('users.index') }}" class="nav-link px-3 text-dark"><i
                                    class="bi bi-people-fill me-1"></i>Users</a>
                        </li>
                    @endcan
                </ul>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        @if (session()->has('users'))
                            <form class="d-none d-lg-block" method="POST" action="{{ route('getuser') }}">
                                @csrf
                                <input type="search" class="form-control" placeholder="Search..." aria-label="Search"
                                    name="name" list="user-suggestions">
                                <datalist id="user-suggestions">
                                    @foreach(session('users') as $user)
                                        <option value="{{ $user }}">
                                    @endforeach
                                </datalist>
                            </form>
                        @endif



                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                @if (Auth::user()->profilePic)
                                    <img src="{{ asset('storage/images/profiles/' . Auth::user()->profilePic) }}" alt="mdo"
                                        width="32" height="32" style="object-fit: cover;" class="rounded-circle me-2">
                                @else
                                    <img src="{{ asset('storage/images/profiles/default.jpg') }}" alt="mdo" width="32"
                                        height="32" class="rounded-circle me-2">
                                @endif

                                <span class="d-none d-sm-inline">{{Auth::user()->name}}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end text-small shadow">
                                <li><a class="dropdown-item" href="{{ route('users.show', Auth::user()) }}">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Sign out</a></li>
                            </ul>
                        </div>
                    @endauth

                    @guest
                        <a href="/login" class="btn btn-outline-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <main class="mb-5">
        @section('content')

        @show
    </main>



    <footer class="footer py-3 mt-auto ">
        <ul class="nav justify-content-center border-bottom pb-3 mb-3">
            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link px-2 text-body-secondary">Home</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Features</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Pricing</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li>
            <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">About</a></li>
        </ul>
        <p class="text-center text-body-secondary">© 2025 StackOverflowed Inc</p>
    </footer>
</body>

</html>