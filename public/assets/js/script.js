// ============================= 
// PLACES DATABASE
// ============================= 
const placesData = {
    popular: [
        {
            id: 1,
            name: 'Mount Everest',
            location: 'Sagarmatha, Solukhumbu',
            area: 'Northeast Nepal',
            description: 'The world\'s highest peak stands majestically at 8,849 meters. Home to the famous Everest Base Camp trek.',
            image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop',
            type: 'Mountain Peak',
            fullDescription: 'Mount Everest is the world\'s highest mountain above sea level, located in the Mahalangur Himal sub-range of the Himalayas. The mountain has attracted the attention of the world\'s adventurers and experts. Thousands of climbers and trekkers visit the region every year to explore its majestic beauty and challenging terrain. The Everest Base Camp Trek is one of the most popular trekking routes in Nepal, offering breathtaking views and an unforgettable experience.'
        },
        {
            id: 2,
            name: 'Kathmandu Durbar Square',
            location: 'Kathmandu, Kathmandu',
            area: 'Central Nepal',
            description: 'Ancient palace complex with stunning temples and historic architecture from the Malla kingdoms.',
            image: 'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?w=500&h=300&fit=crop',
            type: 'Historical Site',
            fullDescription: 'Kathmandu Durbar Square is an ancient palace complex located in the heart of Kathmandu. It showcases some of the finest examples of Newari architecture and craftsmanship. The square is home to many temples and palaces that were built during the Malla dynasty. It is a UNESCO World Heritage Site and attracts thousands of visitors from around the world who come to admire its architectural grandeur and historical significance.'
        },
        {
            id: 3,
            name: 'Pokhara Valley',
            location: 'Pokhara, Kaski',
            area: 'Western Nepal',
            description: 'Scenic lakeside city surrounded by mountains, perfect for paragliding and water activities.',
            image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop',
            type: 'Scenic Valley',
            fullDescription: 'Pokhara is a beautiful lakeside city in western Nepal, known for its stunning views of the Himalayas and the serene Phewa Lake. The city is famous for adventure sports like paragliding, rafting, and kayaking. The World Peace Pagoda offers panoramic views of the valley, and Sarangkot provides excellent sunrise views. Pokhara serves as a gateway to the Annapurna region and is one of Nepal\'s most visited tourist destinations.'
        },
        {
            id: 4,
            name: 'Pashupatinath Temple',
            location: 'Kathmandu, Kathmandu',
            area: 'Central Nepal',
            description: 'Sacred Hindu temple complex along the Bagmati River, one of the holiest pilgrimage sites in Hinduism.',
            image: 'https://images.unsplash.com/photo-1508761590519-ba4e92cacb8d?w=500&h=300&fit=crop',
            type: 'Religious Site',
            fullDescription: 'Pashupatinath is one of the most sacred shrines of Hinduism and is dedicated to Pashupati, a form of Shiva. This ancient temple complex sits on the banks of the sacred Bagmati River and dates back to the 5th century. The temple is renowned for its golden roof and intricate wood carvings. It is a UNESCO World Heritage Site and hosts thousands of devotees and pilgrims throughout the year.'
        },
        {
            id: 5,
            name: 'Boudhanath Stupa',
            location: 'Kathmandu, Kathmandu',
            area: 'Central Nepal',
            description: 'Massive hemispherical dome stupa, one of the largest in the world and a center for Buddhist pilgrimage.',
            image: 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=500&h=300&fit=crop',
            type: 'Buddhist Monument',
            fullDescription: 'Boudhanath Stupa is one of the largest and most beautiful stupas in the world. Located in the Kathmandu valley, it is considered one of the most sacred Buddhist pilgrimage sites. The stupa is believed to contain relics of Kassapa Buddha and is surrounded by prayer wheels and monasteries. The distinctive all-seeing eyes of Buddha painted on the stupa are an iconic symbol of Nepal.'
        },
        {
            id: 6,
            name: 'Chitwan National Park',
            location: 'Chitwan, Chitwan',
            area: 'Central Plains',
            description: 'Wildlife sanctuary home to Bengal tigers, rhinos, and diverse flora and fauna of the Terai region.',
            image: 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=500&h=300&fit=crop',
            type: 'National Park',
            fullDescription: 'Chitwan National Park is one of Nepal\'s most visited protected areas, covering an area of 932 square kilometers. The park is home to the Bengal tiger, one-horned rhinoceros, and numerous other wildlife species. It provides an excellent opportunity for safari adventures and nature walks. The park also protects the endangered gharial crocodile and supports a rich diversity of bird species, making it a paradise for wildlife enthusiasts.'
        }
    ],
    suggested: [
        {
            id: 7,
            name: 'Nagarkot',
            location: 'Nagarkot, Bhaktapur',
            area: 'Eastern Kathmandu Valley',
            description: 'Mountain viewpoint offering panoramic sunrise views of the Himalayan range and surrounding valleys.',
            image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop',
            type: 'Viewpoint',
            fullDescription: 'Nagarkot is a beautiful hilltop village offering spectacular sunrise and sunset views of the snow-capped Himalayan peaks. Located at an elevation of 2,175 meters, it provides a panoramic view of the surrounding valleys. The village has several viewpoints and small temples. It is an ideal destination for photography enthusiasts and those seeking peaceful mountain retreats.'
        },
        {
            id: 8,
            name: 'Annapurna Base Camp',
            location: 'Pokhara, Kaski',
            area: 'Western Nepal',
            description: 'High-altitude trek offering stunning mountain vistas and encounters with Nepalese mountain communities.',
            image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop',
            type: 'Trekking Route',
            fullDescription: 'The Annapurna Base Camp Trek is one of the most rewarding trekking routes in Nepal, offering breathtaking views of the Annapurna Massif. The trek passes through diverse landscapes including rhododendron forests, terraced farmland, and alpine meadows. Trekkers get the opportunity to interact with local Gurung communities and experience their unique culture and hospitality.'
        },
        {
            id: 9,
            name: 'Phewa Lake',
            location: 'Pokhara, Kaski',
            area: 'Western Nepal',
            description: 'Serene alpine lake perfect for boating, fishing, and enjoying mountain reflections on calm waters.',
            image: 'https://images.unsplash.com/photo-1511316695145-4992006ffddb?w=500&h=300&fit=crop',
            type: 'Lake',
            fullDescription: 'Phewa Lake is the most beautiful and largest lake in the Pokhara Valley. The lake offers a serene and peaceful environment with stunning views of the Himalayan peaks reflecting on its calm waters. Visitors can enjoy boating, fishing, and various water sports. The lake is surrounded by charming villages and restaurants, making it an ideal spot for relaxation and recreation.'
        },
        {
            id: 10,
            name: 'Swayambhunath Stupa',
            location: 'Kathmandu, Kathmandu',
            area: 'Central Nepal',
            description: 'Ancient hilltop Buddhist temple complex with intricate architecture and religious significance for Buddhists.',
            image: 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=500&h=300&fit=crop',
            type: 'Buddhist Temple',
            fullDescription: 'Swayambhunath, also known as the Monkey Temple, is one of the most ancient and sacred Buddhist temples in Nepal. Perched on a hilltop overlooking the Kathmandu Valley, it offers panoramic views of the city. The temple is famous for the monkeys that roam freely around the complex. The complex features intricate wood carvings, gilded roof, and beautiful religious sculptures.'
        },
        {
            id: 11,
            name: 'Thamel District',
            location: 'Kathmandu, Kathmandu',
            area: 'Central Kathmandu',
            description: 'Vibrant tourist hub filled with shops, restaurants, cafes, and cultural experiences.',
            image: 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=500&h=300&fit=crop',
            type: 'Urban Area',
            fullDescription: 'Thamel is the main tourist hub of Kathmandu, known for its vibrant street life and bustling atmosphere. The area is filled with restaurants, cafes, shops, and guest houses catering to tourists from around the world. Traditional Nepalese handicrafts, clothing, and souvenirs are readily available. The district is an excellent place to experience local culture, sample authentic Nepalese cuisine, and interact with locals.'
        },
        {
            id: 12,
            name: 'Namo Buddha',
            location: 'Namo Buddha, Kavre',
            area: 'Southeast of Kathmandu',
            description: 'Sacred pilgrimage site with Buddhist monastery perched on a hilltop with panoramic valley views.',
            image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop',
            type: 'Religious Site',
            fullDescription: 'Namo Buddha is a sacred Buddhist pilgrimage site featuring a beautiful monastery perched on a hilltop. According to Buddhist mythology, Buddha sacrificed himself for a hungry tigress at this location. The site offers stunning panoramic views of the surrounding valley and is accessible by a scenic hiking trail. It is a peaceful retreat for spiritual seekers and nature lovers alike.'
        }
    ]
};

// ============================= 
// PAGE NAVIGATION
// ============================= 
document.addEventListener('DOMContentLoaded', () => {
    initializeNavigation();
    loadPlaces();
    setupPageNavigation();
});

function initializeNavigation() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');

    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    // Close menu when link is clicked
    document.querySelectorAll('[data-page]').forEach(link => {
        link.addEventListener('click', (e) => {
            navMenu.classList.remove('active');
            hamburger.classList.remove('active');
        });
    });

    // Highlight active nav link
    window.addEventListener('scroll', () => {
        updateActiveNavLink();
    });
}

function setupPageNavigation() {
    document.querySelectorAll('[data-page]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const page = link.getAttribute('data-page');
            showPage(page);
        });
    });
}

function showPage(pageName) {
    // Hide all pages
    document.querySelectorAll('.page-section').forEach(section => {
        section.classList.remove('active');
    });

    // Show selected page
    const page = document.getElementById(pageName);
    if (page) {
        page.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Update active nav link
    document.querySelectorAll('[data-page]').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-page') === pageName) {
            link.classList.add('active');
        }
    });
}

function updateActiveNavLink() {
    const sections = document.querySelectorAll('.page-section');
    let current = '';

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (scrollY >= sectionTop - 200) {
            current = section.getAttribute('id');
        }
    });

    document.querySelectorAll('[data-page]').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-page') === current) {
            link.classList.add('active');
        }
    });
}

// ============================= 
// LOAD PLACES
// ============================= 
function loadPlaces() {
    loadPlaceCategory('popular', placesData.popular);
    loadPlaceCategory('suggested', placesData.suggested);
}

function loadPlaceCategory(categoryId, places) {
    const container = document.getElementById(categoryId + 'Places');
    container.innerHTML = '';

    places.forEach(place => {
        const placeCard = createPlaceCard(place);
        container.appendChild(placeCard);
    });
}



// ============================= 
// PLACE DETAIL PAGE
// ============================= 
function showPlaceDetail(place) {
    const detailSection = document.getElementById('placeDetail');
    const detailContent = document.getElementById('detailContent');

    detailContent.innerHTML = `
        <button class="back-btn" onclick="goBackToHome()">
            <i class="fas fa-arrow-left"></i> Back to Explore
        </button>
        <img src="${place.image}" alt="${place.name}" class="detail-image">
        <div class="detail-info">
            <span class="detail-type">${place.type}</span>
            <h1 class="detail-name">${place.name}</h1>
            <div class="detail-meta">
                <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>${place.location}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-compass"></i>
                    <span>${place.area}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-info-circle"></i>
                    <span>${place.type}</span>
                </div>
            </div>
            <h2>About this place</h2>
            <p class="detail-description">${place.fullDescription}</p>
        </div>
    `;

    // Hide all pages
    document.querySelectorAll('.page-section').forEach(section => {
        section.classList.remove('active');
    });

    // Show detail page
    detailSection.style.display = 'block';
    detailSection.classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Remove active class from nav links
    document.querySelectorAll('[data-page]').forEach(link => {
        link.classList.remove('active');
    });
}

function goBackToHome() {
    showPage('home');
    document.getElementById('placeDetail').style.display = 'none';
}

// ============================= 
// SMOOTH SCROLLING FOR ANCHORS
// ============================= 
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href === '#home' || href === '#about' || href === '#recommend') {
            return;
        }
        
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// ============================= 
// PARALLAX EFFECT (OPTIONAL)
// ============================= 
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const heroBackground = document.querySelector('.hero-background');
    
    if (heroBackground) {
        heroBackground.style.transform = `translate(-${scrolled * 0.1}px, -${scrolled * 0.1}px)`;
    }
});

// ============================= 
// ADD TO YOUR BACKEND
// ============================= 
// When ready to integrate backend:
// 1. Replace placesData with API calls to your backend
// 2. Example: const response = await fetch('/api/places');
// 3. Update loadPlaces() to use the API data
// 4. Add form submission handler for recommendations
