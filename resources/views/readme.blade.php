@extends("base")

@section('content')
<div class="container mt-5 ">
    <div class="card shadow">
        <div class="card-body">
            <h1 class="mb-4">Comment ça marche ?</h1>
            <div class="readme-content" style="line-height: 1.8;">
                {!! $htmlContent !!}
            </div>
        </div>
    </div>
</div>
@endsection