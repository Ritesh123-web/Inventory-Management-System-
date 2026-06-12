<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory Management System</title>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>

<body>

<nav class="navbar">
  <div class="logo-box"> 
    <img src="images/management.png" alt="Invexa Logo">
    <span>Invexa</span>
  </div>

  <div class="menu-toggle" id="mobile-menu">
    <i class="fas fa-bars"></i>
  </div>

  <div class="nav-container" id="nav-container">

    <div class="nav-links">
      <a href="#hero">Home</a>
      <a href="openinventory.php">Inventory</a>
      <a href="about.php">About</a>
      <a href="features.php">Features</a>
      <a href="solutions.php">Solutions</a>
      <a href="contact.php">Contact</a>
      <a href="login.php" class="login-btn">Login</a>
    </div>
  </div>
</nav>

<section id="hero">
  <div class="hero-bg active" style="background-image: url('images/herobg.jpg');"></div>
  <div class="hero-bg" style="background-image: url('images/hero2.jpg');"></div>
  <div class="hero-bg" style="background-image: url('images/herobg3.jpg');"></div>
  
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1> Welcome To Smart Inventory<br><span>Management System</span></h1>
    <p>
      Manage products, suppliers, stock and reports
      using a powerful, secure and modern inventory system.
    </p>
    <a href="login.php">
      <button class="hero-content button">Explore System</button>
    </a>
  </div>
</section>

<section id="demo-section">
  <div class="container">

    <div class="demo-header">
      <h2>Inventory System Preview</h2>
      <p>
        A quick look at our inventory dashboard and sample electronic products.
        Actual data will be available after login.
      </p>
    </div>
          
    <div class="demo-scroll-wrapper">
      <div class="demo-products auto-scroll" id="scroller">

        <div class="product-card">
          <img src="images/laptops.jpg" alt="Laptop">
          <h4>Laptop</h4>
          <p>Category: Electronics</p>
          <span class="stock in">In Stock</span>
        </div>

        <div class="product-card">
          <img src="images/smartphone.jpg" alt="Smartphone">
          <h4>Smartphone</h4>
          <p>Category: Electronics</p>
          <span class="stock low">Low Stock</span>
        </div>

        <div class="product-card">
          <img src="images/Wireless Headphone Social Media Post Design.jpg" alt="Headphones">
          <h4>Headphones</h4>
          <p>Category: Electronics</p>
          <span class="stock in">In Stock</span>
        </div>

        <div class="product-card">
          <img src="images/keyboard.jpg" alt="Keyboard">
          <h4>Keyboard</h4>
          <p>Category: Electronics</p>
          <span class="stock out">Out of Stock</span>
        </div>

        <div class="product-card">
          <img src="images/smartwatch.jpg" alt="Monitor">
          <h4>Smartwatch</h4>
          <p>Category: Electronics</p>
          <span class="stock low">Low Stock</span>
        </div>

        <div class="product-card">
          <img src="images/Webcam.jpg" alt="Monitor">
          <h4>Webcam</h4>
          <p>Category: Electronics</p>
          <span class="stock out">Out of Stock</span>
        </div>

        <div class="product-card">
          <img src="images/monitor.jpg" alt="Monitor">
          <h4>Monitor</h4>
          <p>Category: Electronics</p>
          <span class="stock out">Out of Stock</span>
        </div>

        <div class="product-card">
          <img src="images/Theater.jpg" alt="Monitor">
          <h4>Home Theater </h4>
          <p>Category: Electronics</p>
          <span class="stock in">In Stock</span>
        </div>

      </div>
    </div>

    <p class="demo-note">
      *Images and data shown above are for demonstration purposes only.
    </p>

  </div>
</section>

<section class="stats">
  <div>
    <h2>15K+</h2>
    <p>Products Managed</p>
  </div>
  <div>
    <h2>98%</h2>
    <p>Stock Accuracy</p>
  </div>
  <div>
    <h2>5K+</h2>
    <p>Active Users</p>
  </div>
</section>

<section class="about-pro" id="about">
  <div class="about-wrapper">

    <div class="about-left">
      <h2>About Inventory Management System</h2>
      <p class="about-desc">
        Our Inventory Management System helps businesses track stock,
        manage products, and generate real-time reports with accuracy
        and efficiency. Designed with a modern interface for fast and
        secure operations.
      </p>

      <div class="about-icons">
        <div class="icon-box">
          <i class="fas fa-boxes-stacked"></i>
          <h4>Stock Control</h4>
          <p>Track inventory levels in real time.</p>
        </div>

        <div class="icon-box">
          <i class="fas fa-user-shield"></i>
          <h4>Admin Security</h4>
          <p>Role-based access and secure login.</p>
        </div>

        <div class="icon-box">
          <i class="fas fa-chart-line"></i>
          <h4>Smart Reports</h4>
          <p>Automated analytics & insights.</p>
        </div>

        <div class="icon-box">
          <i class="fas fa-truck-fast"></i>
          <h4>Supplier Handling</h4>
          <p>Manage suppliers and orders easily.</p>
        </div>
      </div>
    </div>

    <div class="about-right">
      <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" alt="Inventory Illustration">
    </div>

  </div>
</section>

<section id="features">
  <h2>Why Choose Invexa?</h2>

  <div class="feature-grid">
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/679/679720.png">
      <h3>Inventory Control</h3>
      <p>Manage stock levels accurately across categories and locations.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/2942/2942909.png">
      <h3>Stock Alerts</h3>
      <p>Get automatic alerts for low stocks and overstock.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/1087/1087840.png">
      <h3>Supplier Management</h3>
      <p>Easily manage suppliers and vendor details.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/1828/1828919.png">
      <h3>Reports & Analytics</h3>
      <p>Generate detailed reports for better decision making.</p>
    </div>
  </div>
</section>

<section id="solutions" class="solutions-section">

  <div class="solutions-header">
    <h2>Smart Inventory Solutions</h2>
    <p>
      Our system provides intelligent solutions to manage stock,
      suppliers, and reports efficiently—helping businesses make
      faster and smarter decisions.
    </p>
  </div>

  <div class="solutions-grid">

    <div class="solution-card">
      <h3>Stock Optimization</h3>
      <p>Prevent overstock and shortages.</p>
    </div>

    <div class="solution-card">
      <h3>Supplier Management</h3>
      <p>Manage suppliers and deliveries.</p>
    </div>

    <div class="solution-card">
      <h3>Real-Time Tracking</h3>
      <p>Track inventory movements in real time.</p>
    </div>

    <div class="solution-card">
      <h3>Reports & Analytics</h3>
      <p>Analyze inventory and sales performance.</p>
    </div>

  </div>

  <div class="solutions-action">
    <a href="login.php" class="login-btn">Login</a>
  </div>

</section>

<?php include __DIR__ . '/includes/footer_component.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {
  
  // ================= 1. MOBILE MENU LOGIC =================
  const menuToggle = document.getElementById('mobile-menu');
  const navContainer = document.getElementById('nav-container');
  const icon = menuToggle ? menuToggle.querySelector('i') : null;

  if (menuToggle && navContainer) {
    // Toggle Menu
    menuToggle.addEventListener('click', (e) => {
      e.stopPropagation(); // Prevent click from bubbling to document
      navContainer.classList.toggle('active');
      
      // Toggle Icon (Bars <-> Times)
      if (icon) {
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-times');
      }
    });

    // Close menu when clicking ANY link inside it
    navContainer.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navContainer.classList.remove('active');
        if (icon) {
          icon.classList.add('fa-bars');
          icon.classList.remove('fa-times');
        }
      });
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!navContainer.contains(e.target) && !menuToggle.contains(e.target)) {
        navContainer.classList.remove('active');
        if (icon) {
          icon.classList.add('fa-bars');
          icon.classList.remove('fa-times');
        }
      }
    });
  } 

  // ================= 2. SMOOTH INFINITE SCROLLER =================
  const scroller = document.getElementById('scroller');
  
  if (scroller) {
    const scrollerContent = Array.from(scroller.children);
    
    scrollerContent.forEach(item => {
      const duplicatedItem = item.cloneNode(true);
      // specific for accessibility: screen readers ignore duplicates
      duplicatedItem.setAttribute('aria-hidden', 'true'); 
      scroller.appendChild(duplicatedItem);
    });
  }

  // ================= 3. HERO BACKGROUND CROSSFADE =================
  const bgLayers = document.querySelectorAll('.hero-bg');
  
  if (bgLayers.length > 0) {
    let index = 0;
    
    // Ensure first image is visible immediately
    bgLayers[0].classList.add('active');

    setInterval(() => {
      bgLayers[index].classList.remove('active');
      index = (index + 1) % bgLayers.length; // Loop back to 0
      bgLayers[index].classList.add('active');
    }, 4000); // 4 seconds
  }

});
</script>

</body>
</html>
