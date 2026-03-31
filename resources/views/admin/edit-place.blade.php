
@extends('admin.dashboard')


@section('content')
 <div class="topbar">
    <div>
      <h2>Panel to HamroThau</h2>
      <p>Manage HamroThau</p>
    </div>
  
  </div>

<section class="naya">
<div class="naya-container">


<h1>Edit Place</h1>

<form action="/update-place/{{ $place->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="naya-box">
            <label for="name">Name of the place</label>
            <input type="text" name="name" value="{{ $place->name }}">
            
        </div>

         <div class="naya-box">
            <label for="description">Provide description</label>
    <textarea name="description">{{ $place->description }}</textarea>

        </div>

   <div class="naya-box">
            <label for="location">Location</label>
    <input type="text" name="location" value="{{ $place->location }}">

        </div>


         <div class="naya-box">
            <label for="category">Category</label>
    <input type="text" name="category" value="{{ $place->category }}">

        </div>


        <div class="naya-box">
            <label for="image">Provide Image</label>
    <input type="file" name="image">

        </div>


    <button type="submit">Update</button>
</form>
</div>

</section>
@endsection
        
       

     

       

        

