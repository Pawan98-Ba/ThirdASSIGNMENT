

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
    <h1 class="naya-title">Add New Place</h1>

    <form action="/add-place" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="naya-box">
            <label for="name">Name of the place</label>
        <input class="naya-input" type="text" name="name" placeholder="Place Name">

        </div>
        <div class="naya-box">
            <label for="description">Provide description</label>
        <textarea class="naya-textarea" name="description" placeholder="Description"></textarea>

        </div>


        <div class="naya-box">
            <label for="location">Location</label>
        <input class="naya-input" type="text" name="location" placeholder="Location">

        </div>

        <div class="naya-box">
            <label for="category">Category</label>
        <input class="naya-input" type="text" name="category" placeholder="Category">

        </div>

        <div class="naya-box">
            <label for="image">Provide Image</label>
        <input class="naya-file" type="file" name="image">

        </div>

        <button class="naya-button" type="submit">Add Place</button>
    </form>
</div>

</section>
@endsection
