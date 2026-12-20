<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body>

    <!-- Header included in all pages -->
    @section('header')
        <header>
            <p class="h2 container py-3 mb-0">CABECERA DE LA WEB (MASTER)</p>
            <img src="{{ asset('img/header.webp') }}" alt="PHP" class="w-100" style="height: 26vw; object-fit: cover;">
        </header>
    @show

    <!-- Content of each page -->
    <main class="container my-4">
        @yield('content')
    </main>

    <!-- Footer included in all pages -->
    @section('footer')
        <footer>
            <p class="h2 container py-3 mb-0">PIE DE PÁGINA (MASTER)</p>
            <img src="{{ asset('img/footer.png') }}" alt="Laravel PHP Framework" class="w-100" style="height: 26vw; object-fit: cover; object-position: 50% 40%;">
        </footer>
    @show

    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>

</html>
