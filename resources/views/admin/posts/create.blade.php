<x-admin-master>

@section('content')

<h2>Create a post</h2>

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

        <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       class="form-control" 
                       value="{{ old('title') }}" 
                       required>
            </div>

            <div class="form-group">
                <label for="post_image">Image</label>
                <input type="file" 
                       name="post_image" 
                       id="post_image" 
                       class="form-control-file">
            </div>

            <div class="form-group">
                <label for="body">Description</label>
                <textarea name="body" 
                          id="body" 
                          class="form-control" 
                          rows="5" 
                          required>{{ old('body') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>

@endsection

</x-admin-master>