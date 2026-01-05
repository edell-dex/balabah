<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BALABAHXBALE</title>
  <style>
    :root {
      --primary: #000000;
      --primary-dark: #333333;
      --secondary: #ffffff;
      --text: #000000;
      --light: #ffffff;
      --white: #ffffff;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background-color: var(--light);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    /* Header Styles */
    header {
      background-color: var(--primary);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }
    
    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
    }
    
    .logo {
      flex-shrink: 0;
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .logo-container {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .logo-bg {
      width: 140px;
      height: 140px;
      background-color: var(--white);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      border: 3px solid var(--white);
    }
    
    .logo img {
      height: 120px;
      width: auto;
      object-fit: contain;
      transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }
    
    .logo:hover img {
      transform: scale(1.05) rotate(-2deg);
    }
    
    .logo-text {
      display: flex;
      flex-direction: column;
    }
    
    .logo-text .main {
      font-size: 1.8rem;
      font-weight: 800;
      color: #ffffff;
      line-height: 1;
      letter-spacing: -0.5px;
    }

    .logo-text .sub {
      font-size: 1rem;
      font-weight: 500;
      color: #ffffff;
      opacity: 0.8;
      letter-spacing: 1px;
    }
    
    /* Navigation */
    nav {
      display: flex;
      align-items: center;
    }
    
    .nav-links {
      display: flex;
      gap: 2rem;
      list-style: none;
    }
    
    .nav-links a {
      color: #ffffff;
      text-decoration: none;
      font-size: 1.15rem;
      font-weight: 600;
      padding: 0.75rem 0;
      position: relative;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 3px;
      background-color: #ffffff;
      transition: width 0.3s ease;
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 100%;
    }

    .nav-links a:hover {
      color: #ffffff;
      opacity: 0.9;
    }

    .nav-links a.active {
      color: #ffffff;
      font-weight: 700;
    }
    
    /* Mobile Menu Button */
    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      color: #ffffff;
      font-size: 1.8rem;
      cursor: pointer;
      padding: 0.5rem;
    }
    
    /* Main Content */
    main {
      flex: 1;
      max-width: 1400px;
      margin: 3rem auto;
      padding: 0 2rem;
      width: 100%;
    }
    
    .hero {
      background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                  url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
      border-radius: 16px;
      height: 450px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      margin-bottom: 3rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      text-shadow: 0 3px 10px rgba(0,0,0,0.3);
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.2;
      padding: 0 1rem;
    }
    
    .intro {
      text-align: center;
      max-width: 800px;
      margin: 0 auto 4rem;
      padding: 0 1rem;
    }
    
    .intro p {
      font-size: 1.25rem;
      color: #555;
      line-height: 1.8;
    }
    
    /* Features */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2.5rem;
      margin-top: 2rem;
      padding: 0 1rem;
    }
    
    .feature-card {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
      text-align: center;
      border: 1px solid rgba(0,0,0,0.03);
    }
    
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .feature-card h3 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
      color: var(--primary-dark);
    }
    
    .feature-card p {
      color: #666;
      font-size: 1.05rem;
      line-height: 1.7;
    }
    
    /* Menu Highlights */
    .menu-highlights {
      margin: 4rem 0;
      text-align: center;
    }
    
    .menu-highlights h2 {
      font-size: 2.2rem;
      margin-bottom: 2rem;
      color: var(--primary-dark);
    }
    
    .menu-items {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }
    
    .menu-item {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    
    .menu-item:hover {
      transform: translateY(-5px);
    }
    
    .menu-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    
    .menu-item-content {
      padding: 1.5rem;
    }
    
    .menu-item h3 {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
    }
    
    .menu-item p {
      color: #666;
      margin-bottom: 1rem;
    }
    
    .price {
      font-weight: 700;
      color: var(--primary-dark);
      font-size: 1.2rem;
    }
    
    /* Footer */
    footer {
      background-color: var(--primary);
      color: var(--secondary);
      text-align: center;
      padding: 2rem;
      margin-top: 4rem;
      font-weight: 500;
    }
    
    .footer-info {
      display: flex;
      justify-content: center;
      gap: 2rem;
      margin-bottom: 1rem;
      flex-wrap: wrap;
    }
    
    .footer-info div {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    /* Responsive Design */
    @media (max-width: 1200px) {
      .hero h1 {
        font-size: 3rem;
      }
      
      .logo-text .main {
        font-size: 1.6rem;
      }
    }
    
    @media (max-width: 992px) {
      .header-container {
        flex-direction: column;
        gap: 1.5rem;
      }
      
      .logo {
        flex-direction: column;
        text-align: center;
      }
      
      .logo-text {
        align-items: center;
      }
      
      .logo-bg {
        width: 120px;
        height: 120px;
      }
      
      .logo img {
        height: 100px;
      }
      
      nav {
        width: 100%;
        justify-content: center;
      }
    }
    
    @media (max-width: 768px) {
      .hero {
        height: 350px;
        border-radius: 0;
        margin-bottom: 2rem;
      }
      
      .hero h1 {
        font-size: 2.2rem;
      }
      
      .nav-links {
        display: none;
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        padding: 1rem 0;
      }
      
      .nav-links.active {
        display: flex;
      }
      
      .mobile-menu-btn {
        display: block;
      }
      
      nav {
        flex-direction: column;
        gap: 1.5rem;
      }
      
      .features, .menu-items {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
      
      .logo-bg {
        width: 100px;
        height: 100px;
      }
      
      .logo img {
        height: 80px;
      }
      
      .logo-text .main {
        font-size: 1.4rem;
      }
      
      .intro p {
        font-size: 1.1rem;
      }
      
      .feature-card, .menu-item-content {
        padding: 1.5rem;
      }
      
      .feature-card h3, .menu-highlights h2 {
        font-size: 1.3rem;
      }
      
      .feature-card p {
        font-size: 1rem;
      }
    }
    
    @media (max-width: 576px) {
      .header-container,
      main {
        padding: 0 1rem;
      }
      
      .hero {
        height: 300px;
      }
      
      .hero h1 {
        font-size: 1.8rem;
      }
      
      .logo-bg {
        width: 80px;
        height: 80px;
      }
      
      .logo img {
        height: 70px;
      }
      
      .logo-text .main {
        font-size: 1.2rem;
      }
      
      .logo-text .sub {
        font-size: 0.8rem;
      }
      
      .intro {
        margin-bottom: 2.5rem;
      }
      
      footer {
        padding: 1.5rem;
        font-size: 0.9rem;
      }
    }
    
    @media (max-width: 400px) {
      .hero h1 {
        font-size: 1.6rem;
      }
      
      .intro p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-container">
      <div class="logo">
        <div class="logo-container">
          <div class="logo-bg">
            <img src="img/balabah.png" alt="Sunshine Coffee & Eatery" width="1000" height="1000">
          </div>
        </div>
        <div class="logo-text">
          <span class="main">BALABAH</span>
          <span class="sub">X BALE</span>
        </div>
      </div>
      
      <nav>
        <button class="mobile-menu-btn" aria-label="Toggle menu">☰</button>
        <ul class="nav-links">
          <li><a href="homepage.php" class="active">Beranda</a></li>
          <li><a href="index.php">Menu</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
    <section class="hero">
      <h1>Sunshine Coffee & Eatery - Rumahnya Ricebowl Lezat & Thai Tea Autentik</h1>
    </section>
    
    <section class="intro">
      <p>Sunshine Coffee & Eatery menghadirkan pengalaman kuliner yang hangat dan menyenangkan. Nikmati ricebowl lezat dengan bahan premium, Thai tea asli Thailand, dan berbagai minuman spesial dalam suasana yang nyaman dengan WiFi gratis.</p>
    </section>
    
    <section class="features">
      <article class="feature-card">
        <h3>Ricebowl Premium</h3>
        <p>Dibuat dengan nasi pulen dan topping pilihan seperti ayam teriyaki, beef bulgogi, atau sayuran segar untuk menu vegetarian.</p>
      </article>
      
      <article class="feature-card">
        <h3>Thai Tea Autentik</h3>
        <p>Rasa original langsung dari Thailand dengan perpaduan sempurna antara teh, susu, dan gula aren. Tersedia dalam varian panas dan dingin.</p>
      </article>
      
      <article class="feature-card">
        <h3>Side Dish Lezat</h3>
        <p>Temani hidangan utama dengan pilihan side dish seperti chicken katsu, edamame, atau french fries dengan saus spesial.</p>
      </article>
      
      <article class="feature-card">
        <h3>Tempat Nyaman</h3>
        <p>Area cozy dengan desain modern, WiFi gratis, dan stop charger untuk bekerja atau sekadar bersantai.</p>
      </article>
    </section>
    
    <section class="menu-highlights">
      <h2>Menu Andalan Kami</h2>
      <div class="menu-items">
        <div class="menu-item">
          <img src="uploads/ade9710c-266b-46f8-87db-bdfb71146389_Go-Biz_20240129_212556.webp">
          <div class="menu-item-content">
            <h3>Chicken Ricebowl</h3>
            <p>Nasi + Ayam Katsu + Saus Pilihan</p>
            <div class="price">Rp 15.000</div>
          </div>
        </div>
        
        <div class="menu-item">
          <img src="uploads/—Pngtree—iced thai tea in cafe_15781280.png" alt="Thai Tea Original">
          <div class="menu-item-content">
            <h3>Thai Tea</h3>
            <p>Thai Tea Autentik Khas Sunshine</p>
            <div class="price">Rp 12.000</div>
          </div>
        </div>
        
        <div class="menu-item">
          <img src="uploads/4bb0923b-3179-4227-93dc-0784c6fada08_Go-Biz_20240212_170047.webp" alt="Chicken Katsu">
          <div class="menu-item-content">
            <h3>Spaggheti Bolognese</h3>
            <p>Spaghetti dengan saus bolognese</p>
            <div class="price">Rp 17.000</div>
          </div>
        </div>
        
        <div class="menu-item">
          <img src="uploads/a0cc7c64-10e7-492c-9e5e-dd04922286e5_Go-Biz_20240129_215028.webp" alt="Coffee Latte">
          <div class="menu-item-content">
            <h3>Sunshine Platter</h3>
            <p>Platter isi ayam crispy dan garlic fries</p>
            <div class="price">Rp 22.000</div>
          </div>
        </div>
      </div>
    </section>
  </main>
  
  <footer>
    <div class="footer-info">
      <div>
        <span>📅</span>
        <span>Buka Senin - Jumat 09:00 - 17:00</span>
      </div>
      <div>
        <span>📍</span>
        <span>RW.005, Jatiranggon, Kec. Jatisampurna, Kota Bks, Jawa Barat</span>
      </div>
      <div>
        <span>📞</span>
        <span>085929934850</span>
      </div>
    </div>
    <p>&copy; 2025 Sunshine Coffee & Eatery. All rights reserved. | Tempat ngopi dan makan enak</p>
  </footer>

  <script>
    // Mobile menu toggle functionality
    const menuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    
    menuBtn.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      
      // Change icon based on menu state
      if (navLinks.classList.contains('active')) {
        menuBtn.textContent = '✕';
      } else {
        menuBtn.textContent = '☰';
      }
    });
    
    // Close menu when clicking on a link (for single page navigation)
    const navItems = document.querySelectorAll('.nav-links a');
    navItems.forEach(item => {
      item.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
          navLinks.classList.remove('active');
          menuBtn.textContent = '☰';
        }
      });
    });
  </script>
</body>
</html>