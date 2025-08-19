<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Plateforme Étudiant</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="{{asset ('assets/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{ asset ('assets/css/style.css') }}" rel="stylesheet">
</head>
@yield("body")
<body class="d-flex flex-column min-vh-100">

  <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
        <a class="navbar-brand" href="{{route("index")}}">Plateforme Étudiant</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link active" href="{{route("index")}}">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="{{ route("work") }}">Comment ça marche</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>

  <!-- Contenu principal -->
    @yield("content")

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-auto">
    &copy; 2025 Plateforme Étudiant. Tous droits réservés.
  </footer>

  <!-- Bootstrap JS -->
  <script src="{{ asset ('assets/js/bootstrap.min.js')}}"></script>
</body>
</html>