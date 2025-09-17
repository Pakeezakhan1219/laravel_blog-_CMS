<x-admin-master>
@section('content')


@if(Session::has('message'))
<div class="alert alert-danger">{{ Session::get('message') }}</div>
@elseif(Session::has('created'))
<div class="alert alert-info">{{ Session::get('created') }}</div>
@elseif(session::has('updated'))
<div class="alert alert-info">{{ session::get('updated') }}</div>
@endif


<h2>All Posts</h2>
  <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Posts Table</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                       <th>Post Id</th>
                        <td>Owner</td>
                      <th>Title</th>
                      <th>Image</th>
                      <th>Description</th>
                      <th>Created At</th>
                       <th>Udated At</th>
                       <th>Delete</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                       <th>Post Id</th>
                       <td>Owner</td>
                      <th>Title</th>
                      <th>Image</th>
                      <th>Description</th>
                      <th>Created At</th>
                      <th>Udated At</th>
                      <th>Delete</th>
                    </tr>
                  </tfoot>
                <tbody>
                  @foreach($posts as $post)
                  <tr>
                    <td>{{$post->id  }}</td>
                     <td>{{ $post->user->name }}</td>
                    <td><a href="{{ route('post.edit' , $post->id) }}">{{$post->title  }}</a></td>
                  <td>
                    <img height="40px" src="{{  asset('images/' . $post->post_image) }}" alt="image">
                  </td>
                    <td>{{ Str::limit($post->body , '50', '....') }}</td>
                     <td>{{ $post->created_at->diffForHumans() }}</td>
                     <td>{{ $post->updated_at->diffForHumans() }}</td>
                     <form method="post" action="{{ route('post.delete' , $post->id)}}" enctype="multipart/form-data">
                      @csrf
                      @method('DELETE')
                     <td><button class="btn btn-danger">Delete</button></td>
                     </form>
                  </tr>
                  @endforeach
                </tbody>
                </table>                                             
              </div>
            </div>
          </div>

@endsection

@section('scripts')
<script src="{{asset( 'vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

  <!-- Page level custom scripts -->
<script src="{{ asset('js/demo/datatables-demo.js') }}"></script>
@endsection


</x-admin-master>