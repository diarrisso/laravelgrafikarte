@extends('admin.admin')

@section('title', 'All option')

@section('content')

    <div class="d-flex justify-content-between align-items-center">
        <h1> @yield('title')</h1>
        <a href="{{ route('admin.option.create') }}" class="btn btn-primary"> Add the Option</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>name</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>

        @if($options)
        @foreach($options as $option)
            <tr>
                <td>{{ $option->name}} </td>

                <td>
                    <div class="d-flex gap-2 w-100 justify-content-end ">
                        <a href="{{ route('admin.option.edit', $option) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('admin.option.destroy', $option ) }}" method="post" >
                            @csrf
                            @method("delete")
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>


                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $options->links() }}
    @endif
@endsection

