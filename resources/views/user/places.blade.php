  @extends('user.user')

  @section('content')
  
  
  
  
  
  @include('user.discover')
  
  
  <!-- Popular Places -->
            <section id="popular" class="section">
                <div class="section-container">
                    <div class="section-header">
                        <h2>Popular Places</h2>
     
                    </div>
                    <div class="places-grid">
                        <!-- Place 1 -->
                        <div class="place-card">
                            <img src="{{asset('assets/boudha-full-view.jpg')}}" alt="Mount Everest" class="place-image">
                            <div class="place-info">
                                <h3 class="place-name">Boudhanath Stupa </h3>
                                <div class="place-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Boudha, KTM</span>
                                </div>
                           
                                <p class="place-description">Bouddhanath stupa is the most liked sightseeing place in Kathmandu.  And it is very famous and holy place specially of Buddhists People. It is one of the most popular world heritage site of Nepal. </p>
                         
                            </div>
                        </div>

                        <!-- Place 2 -->
                        <div class="place-card">
                            <img src="{{asset('assets/ktm.jpg')}}" alt="Kathmandu Durbar Square" class="place-image">
                            <div class="place-info">
                                <h3 class="place-name">Kathmandu Durbar Square</h3>
                                <div class="place-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>(Central Nepal)</span>
                                </div>
                               
                                <p class="place-description">Ancient palace complex with stunning temples and historic architecture from the Malla kingdoms.</p>
                                
                            </div>
                        </div>


                        <!-- Place 4 -->
                        <div class="place-card">
                            <img src="{{asset('assets/Pashupatinath_Temple-2020.jpg')}}" alt="Pashupatinath Temple" class="place-image">
                            <div class="place-info">
                                <h3 class="place-name">Pashupatinath Temple</h3>
                                <div class="place-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Kathmandu, Kathmandu</span>
                                </div>
                                <p class="place-description">Sacred Hindu temple complex along the Bagmati River, one of the holiest pilgrimage sites in Hinduism.</p>
                            </div>
                        </div>



                        <div class="place-card">
                            <img src="{{asset('assets/garden-of-dreams-cover.png')}}" alt="Pashupatinath Temple" class="place-image">
                            <div class="place-info">
                                <h3 class="place-name">Garden of Dreams</h3>
                                <div class="place-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span> Tridevi Sadak, Kathmandu 44600</span>
                                </div>
                                <p class="place-description">The Garden of Dreams, a neo classical historical garden, is situated in the midst of Kathmandu city, Nepal. It is an architectural landscape that encourages the visitor to stroll around and discover the Garden's treasures from many different vantage points.</p>
                            </div>
                        </div>

                </div>
            </section>

            <!-- Suggested Places -->
            <section id="suggested" class="section section-alt">
                <div class="section-container">
                    <div class="section-header">
                        <h2>Suggested Places</h2>
                        <p class="section-subtitle">Hidden gems waiting to be explored</p>
                    </div>
                    <div class="places-grid">
                        <!-- Place 7 -->
                       

                    
           @foreach($places as $place)

                        <!-- Place 10 -->
                        <div class="place-card">
                   @if($place->image)

                            <img src="{{ asset('storage/' . $place->image) }}" alt="Swayambhunath Stupa" class="place-image">
            @endif

                            <div class="place-info">
                                <h3 class="place-name"> {{ $place->name }}</h3>
                                <div class="place-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span> {{ $place->location }}</span>
                                </div>
                          
                             
                                <a href="{{route('details', $place->id)}}" class="place-btn">Learn More</a>
                            </div>
                        </div>
          @endforeach
    
                    </div>
                </div>
            </section>


@endsection
