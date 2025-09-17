<x-admin-master>

 @section('content')
    @if(Session::has('message'))
<div class="alert alert-danger">{{ Session::get('message') }}</div>
     @endif
  <h2>Users</h2>
  <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Users Table </h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                       <th>User Id</th>
                        <td>User name</td>
                      <th>Name</th>
                      <th>email</th>
                      <th>Avatar</th>
                       <th>Created At</th>
                       <th>Delete</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                        <th>User Id</th>
                        <td>User name</td>
                      <th>Name</th>
                      <th>email</th>
                      <th>Avatar</th>
                      <th>Created At</th>
                      <th>Delete</th>
                    </tr>
                  </tfoot>
                <tbody>
                  @foreach($users as $user)
                  <tr>
                    <td>{{$user->id  }}</td>
                     <td><a href="{{ route('user.profile' , $user->id) }}">{{ $user->username }}</a></td>
                    <td>{{ $user->name }}</a></td>
                     <td>{{ $user->email }}</a></td>
                      <td>
                             <img class="img-profile rounded-circle"
                                src="{{ $user->avatar 
                                        ? (\Illuminate\Support\Str::startsWith($user->avatar, 'http') 
                                                ? $user->avatar 
                                                : asset('storage/' . $user->avatar)) 
                                        : asset('images/default.png') }}"
                                width="60" height="60"
                                alt="avatar">

                      </td>
                     <td>{{ $user->created_at->diffForHumans() }}</td>
                     <form method="post" action="{{ route('users.destroy' , $user->id) }}" enctype="multipart/form-data">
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