<x-admin-master>

@section('content')

<h2>Edit a post</h2>

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('post.update' , $post->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       class="form-control" 
                       value="{{ old('title' , $post->title)  }}" 
                       required>
            </div>

            <div class="form-group">
                        <div class="mb-2">
                            <img   height="200px" width="300" src="{{  asset('images/' . $post->post_image) }}" alt="Post Image" style="max-width:150px;">
                        </div>
                        <label for="post_image">Image</label>
                <input type="file" 
                       name="post_image" 
                       id="post_image" 
                       class="form-control-file"
                       ">
            </div>

            <div class="form-group">
                <label for="body">Description</label>
                <textarea name="body" 
                          id="body" 
                          class="form-control" 
                          rows="5" 
                          required>{{ old('body', $post->body) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>

@endsection

</x-admin-master>