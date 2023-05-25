@extends('admin.admin')

@section('title', $option->exists?  "Edit option" : " create option");

@section('content')

    <h1>@yield('title')</h1>
    <form class="vstack gap-2" action="{{ route( $option->exists ? 'admin.option.update' : 'admin.option.store', $option) }}" method="POST">
        @csrf
        @method($option->exists ? "PUT" : "POST")

            @include('shared.input', ['class' => 'col', 'label' => 'Option',  'name' => 'name', 'value' => $option->name])

            <button class="btn btn-primary">
                @if($option->exists)
                    Modider
                @else
                    Crer
                @endif
            </button>
        </div>
    </form>
@endsection


