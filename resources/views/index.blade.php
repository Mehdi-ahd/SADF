@extends("base")

@section("content")
<main class="flex-grow-1">
    <div class="container py-5">
        <h1 class="text-center mb-4">Bienvenue sur la plateforme des étudiants</h1>
        <p class="text-center text-muted mb-5">Gérez votre progression académique facilement et restez informé tout au long de l’année.</p>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Suivi de vos cours</h5>
                        <p class="card-text">Visualisez vos matières et vos notes en temps réel.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Progression académique</h5>
                        <p class="card-text">Analysez votre évolution par semestre ou par année.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Annonces importantes</h5>
                        <p class="card-text">Restez à jour avec les infos officielles de l’université.</p>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="card text-center shadow-lg">
            <div class="card-body">
                <h4 class="card-title mb-4">Accédez à votre espace personnel</h4>
                <div class="d-grid gap-3 col-12 col-md-6 mx-auto">
                    <a href="{{route("register_form")}}" class="btn btn-success btn-lg">Inscrivez-vous pour avoir accès à votre espace</a>
                    <a href="{{route("login_form")}}" class="btn btn-outline-primary btn-lg">Connectez-vous pour accéder à votre espace</a>
                    @if (auth()->user())
                        <a href="{{route("dashboard")}}" class="btn btn-outline-info btn-lg">Accédez à votre espace</a>
                    @endif
                </div>
            </div>
        </div>

    </div>
</main>


@endsection