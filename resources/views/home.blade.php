@extends('base')

@section('content')


    <x-alert type="danger">

          teste

    </x-alert>

    <div class="bg-light p-5 mb-5 texte-center">
        <div class="container">
            <h1> Agency</h1>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolorem fugiat, voluptatibus! Ab assumenda, atque cum,
                dolores ex iste non nulla, omnis perferendis quibusdam reprehenderit sed vero voluptatem. Amet, labore, tenetur.
            </p>
        </div>
    </div>


    <div class="container">
        <h2> The laste Property</h2>

        <div class="row">

            @foreach($properties as $property)

                <div class="col">
                    @include('property.card')
                </div>

            @endforeach

        </div>



    </div>

@endsection
