@extends('admin.admin')

@section('title', 'All Properties')

@section('content')

    <div class="d-flex justify-content-between align-items-center">
        <h1> @yield('title')</h1>
        <a href="{{ route('admin.property.create') }}" class="btn btn-primary"> Ajouter un Bien</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Surfce</th>
                <th>price</th>
                <th>Ville</th>
                <th>Image</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>

        @if($properties)
        @foreach($properties as $property)
            <tr>
                <td>{{ $property->title}} </td>
                <td>{{$property->surface}} m2</td>
                <td>{{  number_format($property->price, thousands_separator: ' ') }}</td>
                <td>{{$property->city}}</td>
                <td>
                    @if($property->image_path)
                      <img src="{{ $property->imagerUrl() }}"alt="image bien">

                    @endif
                </td>
                <td>
                    <div class="d-flex gap-2 w-100 justify-content-end ">
                        <a href="{{ route('admin.property.edit', $property) }}" class="btn btn-primary">Edit</a>
                        @can("delete", $property)
                        <form action="{{ route('admin.property.destroy', $property ) }}" method="post" >
                            @csrf
                            @method("delete")
                            <button class="btn btn-danger">Delete</button>
                        </form>
                        @endcan
                    </div>


                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $properties->links() }}
    @endif
@endsection

