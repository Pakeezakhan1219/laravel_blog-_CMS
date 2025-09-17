<x-admin-master>

@section('content')
 
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Profile Card -->
                <div class="card shadow-sm bg-light border-0">
                    <div class="card-header  bg-dark text-white">
                        <h4 class="mb-0">User Profile</h4>
                    </div>

                    <div class="card-body text-center">
                        <!-- Avatar -->
                        <img src="{{$user->avatar ? asset('storage/' . $user->avatar) : asset('images/default.png') }}" 
                             class="rounded-circle mb-3" 
                             alt="User Avatar" 
                             width="150" height="150">

                        <h5 class="card-title">{{ $user->name }}</h5>
                        <p class="card-text text-muted">{{ $user->email }}</p>
                    </div>

                    <!-- Update Form -->
                    <div class="card-body">
                        <form action="{{ route('user.masla.update' , $user) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                              <!-- userName -->
                            <div class="form-group mb-3">
                                <label for="username">User Name</label>
                                <input type="text" 
                                       name="username" 
                                       id="username" 
                                       class="form-control" 
                                       value="{{ old('username', $user->username) }}" 
                                       required>
                            </div>

                            <!-- Name -->
                            <div class="form-group mb-3">
                                <label for="name">Name</label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       class="form-control" 
                                       value="{{ old('name', $user->name) }}" 
                                       required>
                            </div>

                            <!-- Email -->
                            <div class="form-group mb-3">
                                <label for="email">Email</label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control" 
                                       value="{{ old('email', $user->email) }}" 
                                       required>
                            </div>

                            <!-- Password -->
                            <div class="form-group mb-3">
                                <label for="password">New Password</label>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control" 
                                       placeholder="Leave blank to keep current">
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group mb-3">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation" 
                                       class="form-control" 
                                       placeholder="Confirm new password">
                            </div>

                            <!-- Avatar Upload -->
                            <div class="form-group mb-4">
                                <label for="avatar">Upload Avatar</label>
                                <input type="file" 
                                       name="avatar" 
                                       id="avatar" 
                                       class="form-control">
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-dark w-100">Update Profile</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
 
<div>
  <br>
</div>


@if (auth()->user()->userHasRole('Admin'))


    <div class="card shadow mb-4 border-0">
            <div class="card-header  py-3">
              <h6 class="m-0 font-weight-bold  text-dark">Roles Table</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>option</th>
                       <th>Id</th>
                       <th>Name</th>
                        <th>Slug</th>
                      <th>Attach</th>
                      <th>Detach</th>
                     
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                        <th>option</th>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Slug</th>
                      <th>Attach</th>
                      <th>Detach</th>
                    </tr>
                  </tfoot>
                <tbody>
                  @foreach($roles as $role)
                  <tr>
                     <td><input type="checkbox"
                     @foreach($user->roles as $user_role)
                      @if($user_role->slug == $role->slug)
                      checked
                      @endif
                     @endforeach
                     ></td>
                    <td>{{$role->id}}</td>
                   <td>{{$role->name}}</td>
                     <td>{{ $role->slug }}</td>
                    <td>
                      <form action="{{ route('user.role.attach' , $user->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="role" value="{{ $role->id }}">
                        <button type="submit" class="btn btn-primary"
                        @if ($user->roles->contains($role))
                        disabled
                        @endif
                        >Attach</button>
                      </form>
                    </td>
                     <td>
                      <form action="{{ route('user.role.dettach' , $user) }}" method="post">
                        @csrf
                        @method('PUT')

                      <button type="submit" class="btn btn-danger"
                       @if (!$user->roles->contains($role))
                        disabled
                        @endif
                        >Detach</button>
                      </form>
                     </td>
                    
                  </tr>
                  @endforeach
                </tbody>
                </table>                                             
              </div>
            </div>
          </div>
@endif

@endsection

</x-admin-master>