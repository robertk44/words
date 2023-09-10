<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>{{ __('app.title_words') }} | @yield('title')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary py-4">
        <div class="container">
            <a class="navbar-brand" href="./">{{ __('app.subtitle_my_first_words') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('words.index') }}">{{ __('words.words') }}</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container">
        <main class="mb-5">
            @yield('content')
        </main>
    </div>
    <div class="container">
        <div class="card">
            <div class="card-header">
                Icons
            </div>
            <div class="card-body text-center h2">
                <i class="bi bi-bag-heart-fill"></i>
                <i class="bi bi-app"></i>
                <i class="bi bi-arrow-right-square-fill"></i>
                <i class="bi bi-bag-check-fill"></i>
                <i class="bi bi-calendar-plus-fill"></i>
            </div>
        </div>
    </div>
</body>

</html>
