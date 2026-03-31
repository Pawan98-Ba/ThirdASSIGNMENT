 @extends('user.user')

 @section('content')



   <section id="place-1" class="page-section detail-page">
             @if($place->image)
                <img src="{{ asset('storage/' . $place->image) }}" width="400">
            @endif
            <div class="detail-info">
       
                <h1 class="detail-name">
                     {{ $place->name }}</h1>
                <div class="detail-meta">
                    <div class="meta-item"><i class="fas fa-map-marker-alt"></i> <span> {{ $place->location }}</span></div>
               
                </div>
                <h2>About this place</h2>
                <p class="detail-description">{{ $place->description }}</p>
            </div>
        </section>

            <a href="{{route('user')}}" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Explore</a>




 @endsection
    