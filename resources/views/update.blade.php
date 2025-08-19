@extends("form")
@section("form-content")
<!-- Conteneur principal -->
<div class="form-container bg-white p-4">
    <h2 class="text-center mb-4">Mise à jour</h2>
    <!-- Formulaire -->
    <form method="post" action="{{ route("update") }}" >
        @csrf
        @if (session("success"))
            <div class="container alert alert-success mt-5">
                {{session("success")}}
            </div>
        @elseif (session("error"))
            <div class="container alert alert-danger mt-5">
                {{session("error")}}
            </div>
        @endif
        <div class="mb-3">
            <label for="lastname" class="form-label">Nom</label>
            <input type="text" class="form-control" id="lastname" name="lastname" value="{{ auth()->user()->lastname }}" >
        </div>
        <div class="mb-3">
            <label for="firstname" class="form-label">Prenom</label>
            <input type="text" class="form-control" id="firstname" name="firstname" value="{{ auth()->user()->firstname }}" >
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse Mail</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email }}" >
        </div>
        
        <div class="mb-3">
            <label for="phone" class="form-label">Numero de telephone</label>
            <input type="text" class="form-control" id="phone" name="phone" value="{{ auth()->user()->phone }}" >
        </div>
       
        <button type="submit" class="btn btn-primary w-100">Modifer</button>
        
    </form>
    <a href="{{ route("dashboard") }}" ><button class="btn btn-danger mt-2 w-100">Annuler</button></a>
</div>
@endsection