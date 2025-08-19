<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Étudiant - Université</title>
    <link href="{{ asset ('assets/css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset ('assets/css/login_style.css')}}">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
        <a class="navbar-brand fs-1" href="{{route("index")}}"><h1>Université</h1></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link active" href="#">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="{{ route("work") }}">Comment ça marche</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>

    <div class="content-wrapper">
        <div class="main-container">
            <div class="left-section">
                <img src="{{asset ('assets/img/etudiant.png')}}" alt="Logo Université">
            </div>
            <div class="right-section">
                <img src="{{ asset ('assets/img/logo_universite.webp')}}" alt="Logo UAC" class="logo">
                <h2>Bienvenue sur la page de connexion des étudiants de l'Université</h2>
                <form method="POST" action="{{route("login")}}">
                    @csrf
                    @if (session("success"))
                        <div class="container alert alert-success">
                            {{ session("success") }}
                        </div>
                    @elseif (session("error"))
                        <div class="container alert alert-danger">
                            {{ session("error")}}
                        </div>
                    @endif
                    <input type="email" id="email" name="email" placeholder="Identifiant (ex: nom.matricule)" required>
                    <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#verificationModal">Se connecter</button>
                </form>
                <div class="footer-links">
                    <a href="#">Mot de passe oublié ?</a>
                    <a href="#">Besoin de vos identifiants ?</a>
                </div>
                <p class="mt-3 text-center ">Pas encore de compte ? <a class="text-decoration-none" href="{{route("register_form")}} ">S'inscrire </a></p>
                <a class="text-decoration-none mt-3 text-center link-dark fw-bold" href="{{route("index")}} ">Revenir à l'acceuil </a>
                <!-- Modal -->
                <div class="modal fade" id="verificationModal" tabindex="-1" aria-labelledby="verificationModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="email" id="modalEmail">
                            <input type="hidden" name="password" id="modalPassword">
                            <div class="modal-header">
                                <h5 class="modal-title" id="verificationModalLabel">Choisissez un moyen de vérification</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <p>Comment souhaitez-vous recevoir votre code de vérification ?</p>
                                <div class="form-check">
                                <input class="form-check-input" type="radio" name="verification_method" id="emailOption" value="email" required>
                                <label class="form-check-label" for="emailOption">
                                    Par e-mail
                                </label>
                                </div>
                                <div class="form-check">
                                <input class="form-check-input" type="radio" name="verification_method" id="whatsappOption" value="whatsapp" required>
                                <label class="form-check-label" for="whatsappOption">
                                    Par WhatsApp
                                </label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Continuer</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        &copy; 2025 Plateforme Étudiant. Tous droits réservés.
    </footer>

    <script src="{{ asset ('assets/js/bootstrap.min.js')}}"></script>
    <script>
        const originalForm = document.querySelector('form[action="{{route("login")}}"]');
        const modalEmail = document.getElementById('modalEmail');
        const modalPassword = document.getElementById('modalPassword');
    
        document.querySelector('[data-bs-target="#verificationModal"]').addEventListener('click', function () {
            modalEmail.value = document.getElementById('email').value;
            modalPassword.value = document.getElementById('password').value;
        });
    </script>
</body>
</html>