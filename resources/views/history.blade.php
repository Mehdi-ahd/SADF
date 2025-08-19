@extends("base")

@section("content")

<div class="container">
    <h2>Historique de connexion</h2>
    <strong>Utilisateur:</strong> {{$user->lastname . " " . $user->firstname}}
    <ul>
        @foreach ($user->ConnectionHistory as $history)
            <li>Connecté le <strong>{{$history->connected_at}}</strong> par <strong>{{$history->method}}</strong> 
                @if ($history->method === "email")
                    a l'adresse <strong>{{$user->email}}</strong>
                @elseif ($history->method === "whatsapp")
                    au numero <strong>{{$user->phone}}</strong>
                @endif
            </li>
        @endforeach
    </ul>
    <div class="container">
        <a href="{{ route("dashboard")}}"><button class="btn btn-primary">< Retour</button></a>
    </div>
</div>

@endsection