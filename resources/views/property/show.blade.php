@extends('base')


@section('title', $property->title )

@section('content')

    <div class="container mt-4">

            <h1>{{ $property->title }}</h1>
            <h1>{{ $property->rooms }} pieces - {{ $property->surface }} m2</h1>

            <div class="text-primary fw-bold" style="font-size: 4rem;">
                 {{ number_format($property->price, thousands_separator: ' ') }} €
             </div>

        <div class="mt-4">
            <h4>{{ __('Interested in the property :title?', ['title' => $property->title]) }}</h4>


            @include('shared.flash')

            <form action="{{ route('property.contact', $property)}}" method="post" class="vstack gap-3">
                 @csrf
                <div class="col row">

                    <x-input class="col" name="firstname" label="Firstname"/>

         {{--           @include('shared.input', ['class' => 'col', 'label' => 'firstname',  'name' => 'firstname'])--}}
                    @include('shared.input', ['class' => 'col', 'label' => 'lastname',  'name' => 'lastname'])
                </div>
                <div class="col row">
                    @include('shared.input', ['class' => 'col', 'label' => 'Telephone',  'name' => 'phone'])
                    @include('shared.input', ['type' => 'email', 'class' => 'col', 'label' => 'Email',  'name' => 'email'])

                </div>
                @include('shared.input', ['type' => 'textarea', 'class' => 'col', 'label' => 'Votre Message',  'name' => 'message'])
                <div>
                    <button class="btn btn-primary"> Nous Contacter</button>
                </div>
            </form>

            <div class="mt-4">
                <p>{!! nl2br($property->description) !!}</p>

                <div class="row">
                    <div class="col-8">

                        <h2>Caracteristique</h2>
                        <table class="table table-striped">

                            <tr>
                                <td> surface habitable</td>
                                <td> {{ $property->surface }} m2</td>
                            </tr>

                            <tr>
                                <td>chambre</td>
                                <td> {{ $property->bedrooms }}</td>
                            </tr>

                            <tr>
                                <td>Etage</td>
                                <td> {{ $property->floor ?: 'Res de chaussé' }}</td>
                            </tr>

                            <tr>
                                <td>Localisation</td>
                                <td>
                                    {{ $property->address }}
                                    {{ $property->city }} ({{ $property->zip_code }})
                                </td>
                            </tr>

                        </table>
                    </div>

                    <div class="col-4">
                        <h2> Spécificités</h2>
                        <ul class="lis-group">
                            @foreach($property->options as $option)

                                <li class="list-group-item">{{ $option->name }}</li>

                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection
