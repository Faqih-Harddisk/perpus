<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@if (session('sukses'))
    <div class="container" style="margin-bottom:0;">
        <div class="alert alert-success">{{ session('sukses') }}</div>
    </div>
@endif

@yield('content')

</body>
</html>