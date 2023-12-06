@extends('admin.admin')

@section('title', $property->exists?  "Edite" : " create");

@section('content')

    <h1>@yield('title')</h1>
    <form class="vstack gap-2" action="{{ route( $property->exists ? 'admin.property.update' : 'admin.property.store', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method($property->exists ? "PUT" : "POST")
        <div class="row">
            @include('shared.input', ['class' => 'col', 'label' => 'Titre',  'name' => 'title', 'value' => $property->title])
            <div class="col row">
                @include('shared.input', ['class' => 'col', 'label' => 'Surface',  'name' => 'surface', 'value' => $property->surface])
                @include('shared.input', ['class' => 'col', 'label' => 'Price',  'name' => 'price', 'value' => $property->price])
            </div>
            @include('shared.input', ['type' => 'textarea', 'name' => 'description', 'value' => $property->description])
            <div class="row">
                @include('shared.input', ['class' => 'col',  'label' => 'rooms' , 'name' => 'rooms', 'value' => $property->rooms])
                @include('shared.input', ['class' => 'col',  'label' => 'bedrooms' , 'name' => 'bedrooms', 'value' => $property->bedrooms])
                @include('shared.input', ['class' => 'col',  'label' => 'floor' , 'name' => 'floor', 'value' => $property->floor])
                @include('shared.input', ['class' => 'col', 'type' => 'file', 'label' => 'image' , 'name' => 'image_path', 'value' => $property->image_path])
            </div>
            <div class="row">
                @include('shared.input', ['class' => 'col',  'label' => 'Adresse' , 'name' => 'address', 'value' => $property->address])
                @include('shared.input', ['class' => 'col',  'label' => 'Ville' , 'name' => 'city', 'value' => $property->city])
                @include('shared.input', ['class' => 'col',  'label' => 'Code Postal' , 'name' => 'zip_code', 'value' => $property->zip_code])
            </div>
            @include('shared.select', ['name' => 'options' , 'label' => 'Options', 'value' => $property->options()->pluck('id'), 'multiple' => true])
            @include('shared.checkbox', ['label' => 'Vendu' , 'name' => 'sold', 'value' => $property->sold, 'options' => $options ])
        </div>
        <div>
            <button class="btn btn-primary">
                @if($property->exists)
                    Modider
                @else
                    Crer
                @endif
            </button>
        </div>
    </form>
@endsection


