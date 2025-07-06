<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leisure Sport Club - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fanwood+Text&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gwendolyn:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
    <div id="header-placeholder"></div>
    <section class="hero-section">
        <img src="{{ asset('img/court.jpg') }}" alt="Leisure Club Tennis Court at Sunset" class="hero-image" onerror="this.onerror=null;this.src='https://placehold.co/1920x800/8B0000/FFFFFF?text=Tennis+Court+Placeholder';">
        <div class="hero-content">
            <h1 class="hero-title">WELCOME TO THE LEISURE CLUB</h1>
            <p class="hero-subtitle">Grace. Glory. Game.</p>
        </div>
        <div class="hero-scroll">
            <a href="#red-section" class="scroll-link">
                <i class="fas fa-chevron-circle-down"></i>
            </a>
        </div>
    </section>
    <section class="mv-section">
    <video controls autoplay muted loop width="100%">
    <source src="{{ asset('videos/montage.mp4') }}" type="video/mp4" />
    Your browser does not support the video tag.
  </video>
</section>
    <section class="collection-section">
  <h2 class="collection-title">Explore Our Activities</h2>
  <div class="collection-grid">
    <div class="collection-item">
      <img src="{{ asset('img/swimmingpool.jpg') }}" alt="Swimming Pool">
      <div class="overlay">Swimming</div>
    </div>
    <div class="collection-item">
      <img src="{{ asset('img/pickeballcourt.jpg') }}" alt="Pickleball Court">
      <div class="overlay">Pickleball</div>
    </div>
    <div class="collection-item">
      <img src="{{ asset('img/archeryrange.jpg') }}" alt="Archery Range">
      <div class="overlay">Archery</div>
    </div>
    <div class="collection-item">
      <img src="{{ asset('img/equestrian.jpg') }}" alt="Equestrian Arena">
      <div class="overlay">Equine</div>
    </div>
  </div>
</section>

<section class="about-section">
    <div class="about-container">
    <h2 class="about-title">Experience Health, Community & Lifestyle with Leisure Sport Club</h2>
    <p class="about-paragraph">
        Leisure Sport Club is a premier destination that blends fitness, fun and relaxation in one vibrant space. 
        From our modern sports facilities to our community-focused programs, we are committed to helping individuals of
        all ages stay active, engaged and inspird. Whether you're an athlete, a beginner or someone simply looking to enjoy
        a healthy lifestyle - you'll find your place with us.</p>
    <p class="about-paragraph">
        With dedicated spaces for swimming, pickleball, archery, equine riding and more, our club is designed to support a wide 
        range of interests and skills levels. Each activity is guided by profesional instructors and maintained to the highest standards 
        for safety and performance.</p>
         <p class="about-paragraph">
    At Leisure Sport Club, it's not just about sports — it's about building a community. We bring people together through tournaments, group classes, youth programs, and wellness events that promote physical health and social connection.
  </p>
  <p class="about-paragraph">
    Join us today and experience the perfect balance of recreation, wellness, and community spirit. Discover what it means to live actively — only at Leisure Sport Club.
  </p>
</section>
   
    
    <div id="footer-placeholder"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function loadHTML(url, elementId) {
            fetch(url)
                .then(response => {
                if (!response.ok) {
                    console.error('Network response was not ok for ' + url + ': ' + response.statusText);
                    document.getElementById(elementId).innerHTML = '<p style="color:red; text-align:center;">Failed to load ' + url + '. Please ensure the file exists in the same directory.</p>';
                    throw new Error('Failed to load ' + url);
                }
                return response.text();
                })
                .then(html => {
                // Remove any existing header/footer before inserting new one
                const container = document.getElementById(elementId);
                if (container) {
                    container.innerHTML = '';
                    container.innerHTML = html;
                }
                })
                .catch(error => {
                console.error('Error loading ' + url + ':', error);
                const placeholder = document.getElementById(elementId);
                if (placeholder && !placeholder.innerHTML.includes('Failed to load')) {
                    placeholder.innerHTML = '<p style="color:red; text-align:center;">Error loading ' + url + '.</p>';
                }
                });
            }
            loadHTML('{{ asset("header.html") }}', 'header-placeholder');
            loadHTML('{{ asset("footer.html") }}', 'footer-placeholder');
        });
    </script>
</body>
</html>
