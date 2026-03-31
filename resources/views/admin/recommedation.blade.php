@extends('admin.dashboard')

@section('content')

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Location</th>
          <th>Category</th>
        </tr>
      </thead>
      <tbody id="table-body">
           @foreach($recommendations as $recommendation)
        <tr>
          <td>{{ $recommendation->id }}</td>
          <td>{{ $recommendation->r_name }}</td>
          <td>{{ $recommendation->r_location }}</td>
          <td>{{ $recommendation->r_category }}</td>
        
        </tr>
          @endforeach

      </tbody>
    </table>

   
  </div>

@endsection