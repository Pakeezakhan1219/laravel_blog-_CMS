<x-admin-master>
@section('content')

<h2>Edit Permission: {{ $permission->name }}</h2>

 <div class="row">
<div class="col-sm-6">
    
 <form action="{{ route('admin.permissions.update', $permission->id) }}" method="post">
@csrf
@method('PUT')
  <div class="form-group">
 <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" name="name" id="name"  value="{{ $permission->name }}">
            </div>
            <button type="submit" class="btn btn-primary mt-2">Update</button>

  </div>

 </form>
</div>
</div>


@endsection

</x-admin-master>