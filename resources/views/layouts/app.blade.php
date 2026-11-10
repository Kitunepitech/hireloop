<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSRF token for JavaScript requests -->
     <meta name="csrf-token" content="{{csrf_token() }}">
    <title>HireLoop</title>

    @vite("resources/js/app.js")
</head>

<body class="d-flex flex-column min-vh-100">

    @include("partials.header")

    <main class="flex-grow-1 bg-body-tertiary">
        @yield("content")
    </main>

    @include("partials.footer")
    
</body>

</html>