<x-admin-master>

@section('content')
 <h2>Edit Role : {{ $role->name }}</h2>

 <div class="row">
<div class="col-sm-6">
    
 <form action="{{ route('admin.roles.update', $role->id) }}" method="post">
@csrf
@method('PUT')
  <div class="form-group">
 <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" name="name" id="name"  value="{{ $role->name }}">
            </div>
            <button type="submit" class="btn btn-primary mt-2">Update</button>

  </div>

 </form>
</div>
</div>

<div class="row">
<div class="col-lg-12">


@if($permissions->isNotEmpty())
 <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Permissions</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Options</th>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Slug</th>
                                 <th>Attach</th>
                                  <th>detach</th>
                
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Options</th>
                               <th>Id</th>
                                <th>Name</th>
                                <th>Slug</th>
                                 <th>Attach</th>
                                  <th>detach</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($permissions as $permission)
                            <tr>
                                <td><input type="checkbox"
                                @foreach ($role->permissions as $role_permission )
                                @if ($role_permission->slug == $permission->slug)
                                    checked
                                @endif
                                @endforeach
                                
                                ></td>
                                <td>{{ $permission->id }}</td>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->slug }}</td> 
                                 <td>
                                    <form action="{{ route('role.permission.attach' , $role) }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="permission" value="{{ $permission->id }}">
                        <button type="submit" class="btn btn-primary"

                        @if ($role->permissions->contains($permission))
                        disabled
                        @endif
                        >Attach
                    </button>
                      </form>

                                   </td>
                                   
                                    <td>
                                    <form action="{{ route('role.permission.detach' , $role) }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="permission" value="{{ $permission->id }}">
                        <button type="submit" class="btn btn-danger"

                        @if (!$role->permissions->contains($permission))
                        disabled
                        @endif
                        >detach
                    </button>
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


</div>
</div>
@endsection
</x-admin-master>