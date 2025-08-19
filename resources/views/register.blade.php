@extends("base")

@section("content")
<body class="bg-light justify-content-center align-items-center vh-100">
    <!-- Conteneur principal -->
    <div class="form-container bg-white p-4">
        <h2 class="text-center mb-4">Inscription</h2>
        
        <!-- Formulaire -->
        <form method="post" action="{{route("register")}}">
            @csrf
            @if (session("error"))
                <div class="container alert alert-danger">
                    {{session("error")}}
                </div>
            @endif
            <!-- Champ Nom -->
            <div class="mb-3">
                <label for="lastname" class="form-label">Nom</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Entrez votre nom" required>
            </div>
            <!-- Champ Prenom -->
            <div class="mb-3">
                <label for="firstname" class="form-label">Prenom</label>
                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Entrez votre prenom" required>
            </div>
            <!-- Champ E-mail -->
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre e-mail" required>
            </div>
            <!-- Champ Mot de passe -->
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
            <div class="mb-3">
                <label for="confirmedpassword" class="form-label">Confirmez le mot de passe</label>
                <input type="password" class="form-control" id="confirmedpassword" name="confirmedpassword" placeholder="Entrez a nouveau votre mot de passe" required>
            </div>
            <!-- Champ Téléphone -->
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone</label>
                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Entrez votre numéro de téléphone" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            <p class="mt-3 text-center">Vous avez déjà un compte ? <a href="{{route("login_form")}}">Se connecter </a></p>
        </form>
    </div>

</body>
<script src="{{asset ('assets/js/script.js')}}"></script>
</html>
@endsection
