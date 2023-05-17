@extends('base')



@section('title', 'Tous les Biens')

@section('content')



    <div class="d-flex justify-content-between align-items-center">

        <h1> @yield('title')</h1>

        <a href="{{ route('admin.create') }}" class="btn btn-primary"> Ajouter un Bien</a>


    </div>


    <table class="table table-striped">

        <thead>

        <tr>

            <th>Titre</th>
            <th>Surfce</th>
            <th>price</th>
            <th>Ville</th>
            <th class="text-end">Action</th>
        </tr>
        </thead>
        <tbody>


        @if($property)

        @foreach($property as $property)

            <tr>
                <td>{{ $property->title}} </td>
                <td>{{$property->surface}} m2</td>
                <td>{{  number_format($property->price, thousands_separator: ' ') }}</td>
                <td>{{$property->city}}</td>
                <td>

                </td>

            </tr>


        @endforeach

        </tbody>
    </table>

  {{ $property->links() }}
    @endif

@endsection

