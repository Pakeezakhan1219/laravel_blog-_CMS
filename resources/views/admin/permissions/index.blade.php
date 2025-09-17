<x-admin-master>
 @section('content')

 <h2>Permissions</h2>
 @if(Session::has('delete-permission'))
<div class="alert alert-danger">{{ Session::get('delete-permission') }}</div>
@elseif(Session::has('updated-permission'))
<div class="alert alert-info">{{ Session::get('updated-permission') }}</div>
@endif

 
<div class="row">

    <!-- Left side (Form) -->
    <div class="col-sm-3">
        <form action="{{ route('admin.permissions.store') }}" method="post">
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
                <h6 class="m-0 font-weight-bold text-primary">Permissions Table</h6>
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
                            @foreach($permissions as $permission)
                            <tr>
                                <td>{{ $permission->id }}</td>
                                <td><a href="{{ route('admin.permissions.edit' , $permission->id ) }}">{{ $permission->name }} </a> </td>
                                <td>{{ $permission->slug }}</td> 
                                 <th>
                                    <Form action="{{ route('admin.permissions.delete' , $permission->id) }}" method="post" >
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