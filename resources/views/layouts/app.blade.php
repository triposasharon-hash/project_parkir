<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkir Kampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    <div class="w-100">

        {{-- Navbar --}}
        @include('partials.navbar')

        {{-- Content --}}
        <div class="p-4">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>