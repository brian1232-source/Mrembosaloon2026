<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mrembo Saloon</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="images/favicon.ico">
  <link rel="stylesheet" href="homepag.css">
</head>
<body>

  <!-- Navigation Bar -->
   <header>
  <nav>
    <div class="logo-section">
      <a href="index.html"><img src="images/u.png" alt="Mrembo Logo" /> </a>
      <a href="index.html"> <div class="logo-text">Mrembo Saloon</div></a>
    </div>
    <div class="user-dropdown">
  <div class="user-label">
    <img src="images/user.jpg" alt="User Icon" class="user-image" />
    <em>Welcome, <?php echo $_SESSION['username']; ?>!</em>
  </div>
  <ul class="dropdown-menu">
     
    <li><a href="form/logout.php" class="btn logout-btn">Logout</a></li>
  </ul>
</div>
    
  
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About Us</a></li>
      <li><a href="services.html">Services</a></li>
      <li><a href="gallery.html">Gallery</a></li>
      <li><a href="pricing.html">Pricing</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
  </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to Mrembo Saloon</h1>
  <p>Glow up with fresh cuts, clean skin & nails that slay — quick, pro, and totally you.</p>
  <a href="https://wa.me/254705897624?text=Hi%20Mrembo%20saloon%20%F0%9F%91%8B%2C%20I%20want%20to%20book%20an%20appointment.%20My%20name%20is%20%5BYour%20Name%5D%20and%20I%27d%20like%20to%20book%20for%20%5Bservice%5D.%20Available%20slots%3F" class="btn">Book Me</a>
  <a href="https://wa.me/254705897624?text=Hey%20there%20%F0%9F%91%8B%2C%20I%27d%20like%20to%20ask%20about%20your%20services%20and%20prices.%20Can%20you%20help%3F" class="chat-button" aria-label="Chat with us">
    
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      Let's Chat
    </a>
  </section>
  <section class="promo-section">
    <div class="promo-content">
  <h2>Get your glow — quick, easy, iconic.</h2>
     <p>
      Welcome to Mrembo Saloon, Kitui’s pal of beauty and grooming. Our prestigious establishment offers a comprehensive range of top-notch services—from chic haircuts to rejuvenating facials, precision grooming, nail care, and trending permanent makeup artistry...
      <a href="about.html" class="read-more">READ MORE</a>
    
     </p>
      <div class="promo-buttons">
      
      <a href="#reviews" class="btn">LEAVE A STAR RATING REVIEW</a>
    </div>
  
  
    </div>
</section>
<!-- Services banner (full-bleed) -->
<section id="services-banner" class="services-banner">
  <div class="services-inner">
    <h2>Our Services</h2>
  </div>
</section>

<!-- Services grid on white background -->
<section class="services-grid-section">
  <div class="services-grid">
    <div class="service-card">
      <img src="images/p.jpg" alt="Braiding">
      <h3>Hair Services</h3>
      <p>Your hair is an expression of who you are. Let us help you make a statement.</p>
      <a href="#hair" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/nail.jpg" alt="Nail Care">

      <h3>Nails & Nail Care</h3>
      <p>Nail care with a touch of glamour, because every detail matters.</p>
      <a href="#nails" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/mass.jpg" alt="Massage">
      <h3>Massage</h3>
      <p>“This isn’t just a massage—it’s a full-body apology for how hard you’ve been working.”</p>
      <a href="#massage" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/makeup.jpg" alt="Makeup Services">
      <h3>Makeup Services</h3>
      <p>Transforming beauty into art, one brushstroke at a time.</p>
      <a href="#makeup" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/wax.jpg" alt="Waxing">
      <h3>Waxing</h3>
      <p>Precision meets sophistication for the modern gent.</p>
      <a href="#grooming" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/fa.jpg" alt="Facial Treatments">
      <h3>Facial Treatments</h3>
      <p>Rejuvenate your skin and spirit with our signature facials.</p>
      <a href="#facial" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/ba.jpg" alt="Clean Cuts">
      <h3>Barbershop services</h3>
      <p>Sharp, stylish, and refined – our cuts speak volumes.</p>
      <a href="#cleancuts" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/bo.jpg" alt="Body Scrub">
      <h3> Body Scrub</h3>
      <p>Celebrating the beauty of every curl, coil, and wave.</p>
      <a href="#texture" class="read-more">Read More +</a>
    </div>
    <div class="service-card">
      <img src="images/to.jpg" alt="Child Haircuts">
      <h3>Tattooing.</h3>
      <p>Crafting adorable, age-appropriate styles for your little ones.</p>
      <a href="#kids" class="read-more">Read More +</a>
    </div>
  </div>
</section>

<!-- Shared service notes panel (populated by JS) -->
<div class="service-notes" id="serviceNotes" aria-hidden="true">
  <div class="panel" role="dialog" aria-modal="false" aria-labelledby="serviceNotesTitle">
    <div class="header-strip">
      <div class="read-tab"><span class="tab-icon">—</span><span class="tab-text">Read More</span></div>
      <button class="close" id="notesClose" aria-label="Close">×</button>
    </div>
    <div class="content">
      <h3 id="serviceNotesTitle">Service Details</h3>
      <div id="serviceNotesBody" tabindex="-1">Select a service to read more about what we offer, duration and add-ons.</div>
    </div>
  </div>
</div>

<script>
  (function attachServiceNotes() {
    const notes = {
      'Hair Services': '<p>At At Mrembo Saloon, we believe your hair is more than style—it’s identity, confidence, and culture. Whether youre going sleek, braided, natural, or bold, our stylists are here to bring your vision to life with skill and care.</p><ul><li>Weaving</li><li>Relaxing </li><li>Braiding</li><li>Treatments</li><li>Dreadlocks</li><li>Hair coloring</li><li>Natural Hair styles Plaiting</li><li>Artificals locs</li></ul>',
      'Nails & Nail Care': '<p>At Mrembo, nail care is more than just polish. It’s about showing your style and feeling good. We take care of your nails with skill and love, so they look fresh and beautiful.We offer:</p>',
      'Massage': '<p>Relaxing and therapeutic massage options. Sessions range 30–90 mins depending on the package.</p>',
      'Makeup Services': '<p>Bridal and event makeup services using high-quality products. Trials available on request.</p>',
      'Waxing': '<p>Full and partial waxing services with high hygiene standards. Consultation recommended for sensitive skin.</p>',
      'Facial Treatments': '<p>Cleansing, exfoliation and nourishing facials tailored to your skin type. Packages available.</p>',
      'Barbershop services': '<p>Precision cuts, fades, shaves and beard grooming for men and boys.</p>',
      'Body Scrub': '<p>Exfoliating body scrubs to leave your skin smooth and refreshed.</p>',
      'Tattooing.': '<p>Professional temporary and semi-permanent tattooing services with hygienic process.</p>'
    };

    function showNotes(title) {
      const root = document.getElementById('serviceNotes');
      const h = document.getElementById('serviceNotesTitle');
      const b = document.getElementById('serviceNotesBody');
      h.textContent = title.toUpperCase();
      b.innerHTML = notes[title] || '<p>Details coming soon.</p>';
      root.classList.add('show');
      root.setAttribute('aria-hidden', 'false');
      // focus body for accessibility
      setTimeout(() => { try { b.focus(); } catch (e) {} }, 120);
      // scroll into view a bit (optional)
      root.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function hideNotes() {
      const root = document.getElementById('serviceNotes');
      root.classList.remove('show');
      root.setAttribute('aria-hidden', 'true');
    }

    // attach to each read-more link inside services-grid
    document.addEventListener('click', function (e) {
      const a = e.target.closest && e.target.closest('.services-grid .read-more');
      if (!a) return;
      e.preventDefault();
      const card = a.closest('.service-card');
      const title = card && card.querySelector('h3') ? card.querySelector('h3').textContent.trim() : 'Service Details';
      showNotes(title);
    });

    // close button
    document.getElementById('notesClose').addEventListener('click', hideNotes);
    // escape key
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hideNotes(); });
  })();
</script>


<section id="mission-banner" class="mission-banner">
  <div class="mission-inner">
    <!-- mission icon: simple filled circle -->
    <svg class="mission-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
      <circle cx="12" cy="12" r="10" fill="#e07a5f" />
    </svg>
    <h2>Our Mission</h2>
    <p>We help you glow — professional hair, skin & nail services that fit your vibe.</p>
  </div>
</section>
<!-- Gallery section: 6 cards, 2 columns on desktop -->
<section class="gallery-section" id="gallery">
  <div class="gallery-grid">
    <div class="gallery-card"><img src="images/ma.jpg" alt="Gallery 1"><div class="caption">Braids & Styles</div></div>
    <div class="gallery-card"><img src="images/me.jpg" alt="Gallery 2"><div class="caption">Nail Art</div></div>
    <div class="gallery-card"><img src="images/dr.jpg" alt="Gallery 3"><div class="caption">Facials</div></div>
    <div class="gallery-card"><img src="images/e.jpg" alt="Gallery 4"><div class="caption">Cuts & Textures</div></div>
    <div class="gallery-card"><img src="images/d.jpg" alt="Gallery 5"><div class="caption">Makeup Looks</div></div>
    <div class="gallery-card"><img src="images/sa.jpg" alt="Gallery 6"><div class="caption">Before & After</div></div>
  </div>
</section>
<section class="pricing-section">
  <h2>Our Pricelist</h2>
  <p class="swipe-note">SWIPE TO VIEW ALL PRICELISTS</p>

  <div class="price-slider">
    <button class="slider-arrow left" aria-label="Previous prices" onclick="prevBox()">‹</button>
    <div class="price-box active">
      <h3>Body Scrub Price List</h3>
      <ul>
        <li>Salt Scrub – <span class="price">Ksh 4,000</span></li>
        <li>Coffee Scrub – <span class="price">Ksh 4,000</span></li>
        <li>Coconut Scrub – <span class="price">Ksh 4,000</span></li>
        <li>Lavender Scrub – <span class="price">Ksh 5,000</span></li>
        <li>Korean Scrub – <span class="price">Ksh 7,000</span></li>
      </ul>
    </div>

    <div class="price-box">
      <h3>Haircut Price List</h3>
      <ul>
        <li>Clean Cut – <span class="price">Ksh 500</span></li>
        <li>Fade – <span class="price">Ksh 700</span></li>
        <li>Kids Cut – <span class="price">Ksh 400</span></li>
        <li>Beard Trim – <span class="price">Ksh 300</span></li>
      </ul>
    </div>

    <div class="price-box">
      <h3>Nail Care Price List</h3>
      <ul>
        <li>Manicure – <span class="price">Ksh 1,000</span></li>
        <li>Pedicure – <span class="price">Ksh 1,200</span></li>
        <li>Gel Polish – <span class="price">Ksh 1,500</span></li>
        <li>Full Set – <span class="price">Ksh 2,000</span></li>
      </ul>
    </div>
    <button class="slider-arrow right" aria-label="Next prices" onclick="nextBox()">›</button>
  </div>

  <div class="slider-controls">
    <button onclick="showBox(0)">1</button>
    <button onclick="showBox(1)">2</button>
    <button onclick="showBox(2)">3</button>
  </div>
</section>
<section class="locate-us">
  <div class="locate-container">
    <!-- Left: Image -->
    <div class="locate-image">
      <img src="images/sa.jpg" alt="Mrembo Saloon Building">
    </div>

    <!-- Right: Contact Info -->
    <div class="locate-info">
      <h2>LOCATE US</h2>
      <h3>Get In Touch With Us Through Below Contacts</h3>
      <p>
        Mrembo Saloon is located in a serene environment along Biashara Street, just 1km from the main road . We offer beauty and relaxation services in a peaceful setting.
      </p>

      <div class="contact-box">
        <h4>We located</h4>
        <p>Mrembo Saloon, Biashara Street, Kitui, Kenya</p>
      </div>

      <ul class="contact-list">
        <li><span class="icon">📧</span> hello@mrembosaloon.com</li>
        <li><span class="icon">📞</span> +254 710 123 456</li>
        <li><span class="icon">📅</span> Monday – Saturday, 9am – 6pm</li>
      </ul>
    </div>
  </div>
</section>




  <!-- Footer Section -->
  <footer class="footer">
    <div class="footer-container">
      
      <!-- Beauty Parlor Info -->
      <div class="footer-column">
        <h2 class="brand">Mrembo Saloon</h2>
        <p class="tagline">Glow up with fresh cuts, clean skin & nails that slay — quick, pro, and totally you.</p>
       
      </div>
        
        
      <!-- Working Hours -->
      <div class="footer-column">
        <h3>Working Hours</h3>
        <p>We welcome you every day:</p>
        <ul>
          <li>Mon–Fri: 08:00 - 22:00</li>
          <li>Saturday: 08:00 - 20:00</li>
          <li>Sunday: 08:00 - 20:00</li>
        </ul>
      </div>

      <!-- Navigation -->
      <div class="footer-column">
        <h3>quick links</h3>
        <ul>
          <li><a href="about.html">About Us</a></li>
          <li><a href="services.css">Services</a></li>
          <li><a href="gallery.html">Gallery</a></li>
          <li><a href="pricing.html">Pricing</a></li>
          <li><a href="homepage.html">Home</a></li>
          <li><a href="contacts.html">Contacts</a></li>
         
        </ul>
      </div>

      <!-- Contact -->
<div class="footer-column">
  <h3>Contact</h3>
  <ul>
    <li><a href="tel:+254712345678">Call: +254 712 345 678</a></li>
    <li><a href="https://wa.me/254712345678">WhatsApp: Chat Now</a></li>
    <li><a href="mailto:info@mrembosaloon.com">Email: info@mrembosaloon.com</a></li>
    <li><a href="#">Location: Kitui Town, Kenya</a></li>
  </ul>
</div>

      
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <span>© CREATED BY BN GRAPHICS</span>
      <span>ALL RIGHTS RESERVED</span>
    </div>
  </footer>

</body>
<script>
  document.addEventListener('DOMContentLoaded', function initPriceSlider() {
    try {
      const boxes = Array.from(document.querySelectorAll('.price-box'));
      const slider = document.querySelector('.price-slider');
      let current = boxes.findIndex(b => b.classList.contains('active'));
      if (current === -1) current = 0;
      let timer = null;

      function showBox(index) {
        if (!boxes.length) return;
        boxes.forEach((box, i) => box.classList.toggle('active', i === index));
        current = index;
      }

      function nextBox() {
        if (!boxes.length) return;
        const next = (current + 1) % boxes.length;
        showBox(next);
        resetTimer();
      }

      function prevBox() {
        if (!boxes.length) return;
        const prev = (current - 1 + boxes.length) % boxes.length;
        showBox(prev);
        resetTimer();
      }

      function startTimer() {
        if (timer) clearInterval(timer);
        if (boxes.length <= 1) return; // nothing to autoplay
        timer = setInterval(() => {
          const next = (current + 1) % boxes.length;
          showBox(next);
        }, 4000);
      }

      function resetTimer() {
        if (timer) clearInterval(timer);
        startTimer();
      }

      // Expose controls to inline onclick handlers
      window.showBox = showBox;
      window.nextBox = nextBox;
      window.prevBox = prevBox;

      // pause on hover
      if (slider) {
        slider.addEventListener('mouseenter', () => { if (timer) clearInterval(timer); });
        slider.addEventListener('mouseleave', () => resetTimer());
      }

      // start autoplay if there are multiple boxes
      startTimer();
      // debug
      // console.log('Price slider initialized. boxes:', boxes.length, 'current:', current);
    } catch (err) {
      console.error('Price slider init error:', err);
    }
  });
</script>

  

</html>