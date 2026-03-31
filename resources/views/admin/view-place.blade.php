
@extends('admin.dashboard')

@section('content')
 <div class="topbar">
    <div>
      <h2>Panel to HamroThau</h2>
      <p>Manage HamroThau</p>
    </div>
  
  </div>



  <div class="hold-details">
               <h1>Admin - Place Details</h1>
            <div class="detail-img">
                   @if($place->image)
                <img src="{{ asset('storage/' . $place->image) }}" width="400">
            @endif
            </div>
          
            <div class="detail-container">

                <div class="detail-view">
                    <p>
                        Name : 
                    </p>
                    <p>

                     {{ $place->name }}</p>

                </div>

                
                <div class="detail-view">
                    <p>
                        Description : 
                    </p>
                    <p>

                     {{ $place->description }}</p>

                </div>

                <div class="detail-view">
                     <p>Location:</p> <p> {{ $place->location }}</p>
                </div>

                <div class="detail-view">
                <p>Category: </p> <p> {{ $place->category }}</p>

                </div>
         
               

               

                <a href="{{route('dash')}}">⬅ Back to Admin Panel</a>


            </div>
  </div>

@endsection