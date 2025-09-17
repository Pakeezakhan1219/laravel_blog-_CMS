<x-admin-master>
 @section('content')

@if(Session::has('delete-role'))
<div class="alert alert-danger">{{ Session::get('delete-role') }}</div>
@elseif(Session::has('updated-role'))
<div class="alert alert-info">{{ Session::get('updated-role') }}</div>
@endif

 <h2>Roles</h2>
<div class="row">

    <!-- Left side (Form) -->
    <div class="col-sm-3">
        <form action="{{ route('admin.roles.store') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Submit</button>
        </form>
    </div>

    <!-- Right side (Table) -->
    <div class="col-sm-9">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Roles Table</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Slug</th>
                                 <th>Delete</th>
                
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                               <th>Id</th>
                                <th>Name</th>
                                <th>Slug</th>
                                 <th>Delete</th>
                          
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->id }}</td>
                                <td><a href="{{ route('admin.roles.edit' , $role->id ) }}">{{ $role->name }} </a> </td>
                                <td>{{ $role->slug }}</td> 
                                 <th>
                                    <Form action="{{ route('admin.roles.delete' , $role->id) }}" method="post" >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger">delete</button>
                                    </Form>
                                   </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>                                             
                </div>
            </div>
        </div>
    </div>

</div>

 @endsection


</x-admin-master>