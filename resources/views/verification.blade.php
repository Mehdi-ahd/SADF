@extends("base")

@section("content")
<body class="bg-light justify-content-center align-items-center vh-100">
    <div class="form-container bg-white p-4">
        <h2 class="text-center mb-4">Vérification</h2>
        
        <form method="post" action="{{route("verification")}}">
            @csrf
            @if (session("success"))
                <div class="container alert alert-success">
                    {{session("success")}}
                </div>
            @elseif (session("error"))
                <div class="alert alert-danger">
                    {{session("error")}}
                </div>
            @elseif (session("message"))
                <div class="alert alert-info">
                    {{session("message")}}
                </div>
            @endif
            <div class="mb-3">
                <label for="code" class="form-label">Code de vérification</label>
                <input type="text" class="form-control" id="code" name="code" placeholder="Entrez le code de verification" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Vérifier</button>
            <p class="mt-3 text-center">Vous avez déjà un compte ? <a href="{{route("login_form")}}">Se connecter </a></p>
        </form>
    </div>

</body>
</html>
@endsection
