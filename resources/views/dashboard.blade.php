@extends("base")

@section("content")

<div class="container mt-5">
    @if (session("success"))
        <div class="container alert alert-success mt-5">
            {{session("success")}}
        </div>
    @elseif (session("error"))
        <div class="container alert alert-danger mt-5">
            {{session("error")}}
        </div>
    @endif
    <div class="container h2">
        Bienvenue 
        {{ auth()->user()->firstname . " " . auth()->user()->lastname }}
    </div>
    <div class="container mt-4 flex-grow-1">
        <h3>Informations du profil</h3>
        <div class="d-flex align-items-center mb-3">
            <div>
                <p><strong>Nom et Prenom :</strong> {{ auth()->user()->firstname . " " . auth()->user()->lastname }} </p>
                <p><strong>Email :</strong> {{ auth()->user()->email }}</p>
                <p><strong>Numéro de téléphone :</strong>{{ auth()->user()->phone }} </p>
            </div>
        </div>
        <div class="container mb-3">
            <a href="{{ route('update_form') }}" ><button type="submit" class="btn btn-primary">Modifier les informations</button></a> 
        </div>
        <div class="container mb-3">
            <a href="{{ route("history") }}" ><button type="submit" class="btn btn-primary">Consulter l'historique de connexion</button></a> 
        </div>
        <div class="container ">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Déconnexion</button>
                </form>
            @endauth
        </div>
        
    </div>
    
</div>

@endsection