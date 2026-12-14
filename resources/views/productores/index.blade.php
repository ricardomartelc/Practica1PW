{{-- Lista de productores (ProductorController@index). Necesita: $productores --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Productores</h1>
        <p>Quién produce lo que compras y en qué municipio.</p>
    </header>

    <section class="dash">
        <div class="products">
            @foreach ($productores as $productor)
                <article class="card">
                    <div class="card-body">
                        <h3><a href="{{ route('productores.show', $productor) }}">{{ $productor->nombre }}</a></h3>
                        <p class="origin">{{ $productor->municipio }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
