    
    
    
    @extends('user.user')
    
    
    @section('content')
    
    
    
    <section id="recommend" class="page-section">
            <div class="recommend-container">
                <div class="recommend-header">
                    <h1>Share Your Experience</h1>
                    <p>Have a recommendation? We'd love to hear from you!</p>
                </div>
                <div class="recommend-content">
                   <form action="/add-recommendation" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="naya-box">
                            <label for="r_name">Name of the place</label>
                        <input class="naya-input" type="text" name="r_name" placeholder="Place Name">

                        </div>
                        <div class="naya-box">
                            <label for="r_description">Provide description</label>
                        <textarea class="naya-textarea" name="r_description" placeholder="Description"></textarea>

                        </div>


                        <div class="naya-box">
                            <label for="r_location">Location</label>
                        <input class="naya-input" type="text" name="r_location" placeholder="Location">

                        </div>

                        <div class="naya-box">
                            <label for="r_category">Category</label>
                        <input class="naya-input" type="text" name="r_category" placeholder="Category">

                        </div>

                        <div class="naya-box">
                            <label for="r_image">Provide Image</label>
                        <input class="naya-file" type="file" name="r_image">

                        </div>

                        <button class="naya-button" type="submit">Add Place</button>
                    </form>
                </div>
            </div>
        </section>


        @endsection