@extends("admin.admin")

@section("content")

  <h1> se connecter</h1>


    <div class="card">

        <div class="card-body">

            <form action="{{ route('auth.login.submit') }}" method="post" class="vstack gap-3">
              @csrf
                <div class="form-group">

                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}">
                    @error("email")
                       {{ $message }}
                    @enderror
                </div>

                <div class="form-group">

                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" id="password" >
                    @error("password")
                    {{ $message }}
                    @enderror
                </div>

                <button type="submit">Se Connecter</button>


            </form>

        </div>
    </div>


@endsection
