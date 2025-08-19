@include("base")

@section("logout")

    @if (auth()->check()) <!-- Vérifie si un utilisateur est connecté -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf <!-- Token CSRF pour la sécurité -->
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    @else
        <p>Vous n'êtes pas connecté.</p>
    @endif

@endsection