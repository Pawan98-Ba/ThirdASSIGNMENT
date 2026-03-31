  
  @extends('admin.dashboard')
  
  
 @section('content') 

 

  <div class="topbar">
    <div>
      <h2>Panel to HamroThau</h2>
      <p>Manage HamroThau</p>
    </div>
    <button class="btn btn-primary">
      <a href="{{route('add-place')}}" class="btn">+ Add places</a>
    </button>
  </div>
  
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Location</th>
          <th>Category</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="table-body">
           @foreach($places as $place)
        <tr>
          <td>{{ $place->id }}</td>
          <td>{{ $place->name }}</td>
          <td>{{ $place->location }}</td>
          <td>{{ $place->category }}</td>
          <td class="action-td">
              <button>
                 <a href="{{route('view', $place->id)}}" class="btn">View Details</a>
                 
              </button>
              <button>
                 <a href="{{route('edit-place', $place->id)}}" class="btn">Edit</a>
              </button>
                
               
              <form action="{{route('delete-place', $place->id)}}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" >Delete</button>
                </form>
          </td>
        </tr>
          @endforeach

      </tbody>
    </table>

   
  </div>


@endsection
