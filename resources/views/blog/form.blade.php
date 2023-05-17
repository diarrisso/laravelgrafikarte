<form action="" method="post" enctype="multipart/form-data" class="vstack gap-2">

        @csrf
    @method($post->id ? "PATCH" : "POST")

    <label for="title"> title </label>
    <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="form-control">
            @error('title')
            {{ $message }}
            @enderror

    <label for="image"> imaage </label>
    <input type="file" name="image" id="image" class="form-control">
        @error('image')
        {{ $message }}
        @enderror

    <label for="slug"> slug </label>
        <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="form-control">
        @error('slug')
        {{ $message }}
        @enderror
        <label>
            <textarea name="content" >{{ old('content', $post->content) }}</textarea>
            @error('content')
            {{ $message }}
            @enderror
        </label>
        <label for="category_id"> Categpry </label>
        <select name="category_id" id="category_id" >
            <option value=""> selectionner une category</option>
            @foreach($categories as  $categorie)
                <option  @selected( old( 'category_id', $post->category_id  ) == $categorie->id ) value="{{ $categorie->id }}"> {{ $categorie->name }}</option>
            @endforeach
        </select>
        @error('category_id')
        {{ $message }}
        @enderror
    {{--    @php
             $tagsId = $post->tags->pluck('id');
        @endphp--}}
       {{-- <label for="tags"> Tags </label>
        <select name="tags[]" id="tags"  multiple>
            <option value=""> selectionner plusieurs Tags</option>
            @foreach( $tags as  $tag )
                <option @selected($tagsId) value="{{ $tag->id }}"> {{ $tag->name }}</option>
            @endforeach
        </select>--}}
      {{--  @error('tags')
           {{ $message }}
        @enderror--}}

        <button type="submit">

            @if( $post->id)
                Edite
            @else
                Submit
            @endif
        </button>

    </form>
