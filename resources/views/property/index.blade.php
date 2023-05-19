@extends('base')


@section('title', 'Tous nos Biens' )

@section('content')

    <div class="bg-light p-5 mb-5 text-center">

        <form action=""  method="get" class="container d-flex gap-2">

            <input type="number" name="surface" id="surface" placeholder="Surface min" value="{{ $input['surface'] ?? '' }}">
            <input type="number" name="rooms" id="rooms" placeholder="Nombre de piece" value="{{ $input['rooms'] ?? '' }}">
            <input type="number" name="price" id="price" placeholder="Budget max" value="{{ $input['price'] ?? '' }}">
            <input  name="title" id="title" placeholder="Mot cle" value="{{ $input['title'] ?? '' }}">
            <button class="btn btn-primary btn-sm flex-grow-0">
                    Search
            </button>

        </form>
    </div>
    <div class="container">
        <div class="row">
            @forelse( $properties as $property)
                <div class="col-3 mb-4">
                    @include('property.card')
                </div>
            @empty
                <div class="col-3 mb-4">
                 <h1>No data</h1>
                </div>
            @endforelse
        </div>
    </div>

    <div class="container">

        {{ $properties->links() }}
    </div>

@endsection
