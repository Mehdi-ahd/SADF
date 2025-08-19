<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="{{asset ('assets/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{ asset ('assets/css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light justify-content-center align-items-center vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
        <a class="navbar-brand" href="#">Plateforme Étudiant</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link active" href="{{route("index")}}">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Comment ça marche</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>
    @yield("form-content")
</body>
</html>