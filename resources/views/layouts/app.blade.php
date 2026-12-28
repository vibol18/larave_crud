<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Students') — {{ config('app.name', 'Laravel') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body class="bg-body-tertiary">
        <nav class="navbar navbar-expand-lg bg-white border-bottom">
            <div class="container d-flex align-items-center gap-3">
                <a class="navbar-brand fw-semibold" href="{{ route('students.index') }}">
                    {{ config('app.name', 'Laravel') }} — Students
                </a>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('teachers.index') }}">Teachers</a>
                <a class="btn btn-primary btn-sm ms-auto" href="{{ route('students.create') }}">Add Student</a>
            </div>
        </nav>

        <main class="container py-4">
            @if (session('status'))
                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    </body>
</html>
