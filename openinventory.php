<?php
$pageTitle = 'Inventory Preview | Invexa';
$activePage = 'inventory';
$extraStyles = ['css/openinventory.css?v=20260324-2'];
$extraScripts = ['js/openinventory.js?v=20260324-2'];
include __DIR__ . '/includes/marketing_header.php';
?>

    <section class="page-hero inventory-page-hero">
        <div class="hero-card inventory-hero-card fade-in">
            <div class="hero-grid inventory-hero-layout">
                <div class="inventory-hero-copy">
                    <span class="eyebrow">Inventory Preview</span>
                    <h1 class="hero-title">Explore the electronics catalog in a cleaner and more professional preview.</h1>
                    <p class="hero-copy">
                        Browse products in a tighter layout with visible stock status, easier category navigation,
                        and a hero section that fits the same design language as the rest of Invexa.
                    </p>

                    <div class="hero-actions">
                        <a class="btn-primary" href="#mobiles">Explore Categories</a>
                        <a class="btn-secondary" href="login.php">Open System</a>
                    </div>

                    <div class="inventory-hero-points">
                        <div class="inventory-hero-point">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>5 organized electronics categories</span>
                        </div>
                        <div class="inventory-hero-point">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Search-focused product browsing</span>
                        </div>
                        <div class="inventory-hero-point">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Clear stock visibility for every item</span>
                        </div>
                    </div>
                </div>

                <div class="hero-panel inventory-hero-panel">
                    <div class="panel-card">
                        <p class="panel-label">Preview Scope</p>
                        <p class="panel-value"> Demo items</p>
                        <p class="panel-copy">Mobiles, laptops, monitors, watches, and accessories arranged in a cleaner catalog view.</p>
                    </div>

                    <div class="panel-card inventory-hero-image-panel">
                        <div class="inventory-hero-image-wrap">
                            <img
                                src="https://images.unsplash.com/photo-1550009158-9ebf69173e03?w=1200&auto=format&fit=crop"
                                alt="Electronics inventory preview"
                            >
                            <span class="inventory-hero-image-badge">Live Inventory Preview</span>
                        </div>
                        <div class="inventory-hero-image-copy">
                            <strong>Modern electronics overview</strong>
                            <span>Same marketing header and footer, with a cleaner and properly sized hero section.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="inventory-toolbar fade-in">
        <div class="inventory-toolbar-copy">
            <span class="inventory-toolbar-label">Browse Inventory</span>
            <h2>Search products, then move between categories without losing context.</h2>
            <p>Use the preview search to filter by brand or product name while keeping each category section easy to jump through.</p>
        </div>
        <div class="inventory-toolbar-side">
            <label class="inventory-search" for="inventorySearch">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="inventorySearch"
                    placeholder="Search inventory preview"
                    aria-label="Search inventory preview"
                >
            </label>

            <div class="inventory-toolbar-pills" aria-hidden="true">
                <span>Mobiles</span>
                <span>Laptops</span>
                <span>Monitors</span>
                <span>Watches</span>
                <span>Accessories</span>
            </div>
        </div>
    </section>

    <div class="category-nav">
        <div class="cat-container">
            <a href="#mobiles" class="cat-link active">Mobiles</a>
            <a href="#laptops" class="cat-link">Laptops</a>
            <a href="#monitors" class="cat-link">Monitors</a>
            <a href="#watches" class="cat-link">Watches</a>
            <a href="#accessories" class="cat-link">Accessories</a>
        </div>
    </div>

    <main class="main-container">

        <section id="mobiles" class="inventory-section">
            <div class="section-header">
                <div>
                    <span class="section-kicker">Electronics Category</span>
                    <h2><i class="fa-solid fa-mobile-screen"></i> Mobile Phones</h2>
                </div>
                <span class="item-count">6 Items</span>
            </div>
            <div class="product-grid">
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/Iphone.jpg" alt="iPhone"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Apple</span><h3>iPhone 16 Pro </h3><div class="meta"><span class="qty">Qty: 42</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/oneplus.jpg" alt="oneplus"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">OnePlus</span><h3>OnePlus 12</h3><div class="meta"><span class="qty warning">Qty: 05</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/oppo.jpg" alt="Oppo"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Oppo</span><h3>Oppo Find X7</h3><div class="meta"><span class="qty">Qty: 18</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/Realme.jpg" alt="Realme"><span class="badge out-stock">Out of Stock</span></div>
                    <div class="details"><span class="brand">Realme</span><h3>Realme GT Neo5</h3><div class="meta"><span class="qty danger">Qty: 0</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/xiomi.jpg" alt="Xiomi"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Xiomi</span><h3>Xiomi 14 Ultra</h3><div class="meta"><span class="qty">Qty: 12</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/samsung.jpg" alt="Samsung"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">Samsung</span><h3>Samsung Galaxy S24 Ultra</h3><div class="meta"><span class="qty warning">Qty: 03</span></div></div>
                </div>
            </div>
        </section>

        <section id="laptops" class="inventory-section">
            <div class="section-header">
                <div>
                    <span class="section-kicker">Electronics Category</span>
                    <h2><i class="fa-solid fa-laptop"></i> Laptops</h2>
                </div>
                <span class="item-count">5 Items</span>
            </div>
            <div class="product-grid">
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/applelaptop.jpg" alt="Apple"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Apple</span><h3>MacBook Air M3</h3><div class="meta"><span class="qty">Qty: 55</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/delllap.jpg" alt="Dell"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Dell</span><h3>XPS 15</h3><div class="meta"><span class="qty">Qty: 20</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/hplaptop.jpg" alt="HP"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">HP</span><h3>Spectre x360</h3><div class="meta"><span class="qty warning">Qty: 04</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/msilaptop.jpg" alt="MSI"><span class="badge out-stock">Out of Stock</span></div>
                    <div class="details"><span class="brand">MSI</span><h3>GS66 Stealth</h3><div class="meta"><span class="qty danger">Qty: 0</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/lenvolaptop.jpg" alt="Lenovo"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Lenovo</span><h3>ThinkPad X1 Carbon</h3><div class="meta"><span class="qty">Qty: 10</span></div></div>
                </div>
            </div>
        </section>

        <section id="monitors" class="inventory-section">
            <div class="section-header">
                <div>
                    <span class="section-kicker">Electronics Category</span>
                    <h2><i class="fa-solid fa-desktop"></i> Monitors</h2>
                </div>
                <span class="item-count">5 Items</span>
            </div>
            <div class="product-grid">
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/monitor1.jpg" alt="LG"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">BenQ</span><h3>UltraGear 27" OLED</h3><div class="meta"><span class="qty">Qty: 15</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/monitor2.jpg" alt="Samsung"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">Samsung</span><h3>Odyssey G9 Neo</h3><div class="meta"><span class="qty warning">Qty: 02</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/monitor3.jpg" alt="Dell"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Dell</span><h3>UltraSharp 32" 4K</h3><div class="meta"><span class="qty">Qty: 30</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/monitor4.jpg" alt="LG"><span class="badge out-stock">Out of Stock</span></div>
                    <div class="details"><span class="brand">LG</span><h3>PD3220U Designer</h3><div class="meta"><span class="qty danger">Qty: 0</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/monitor5.jpg" alt="Asus"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Asus</span><h3>ProArt Display</h3><div class="meta"><span class="qty">Qty: 08</span></div></div>
                </div>
            </div>
        </section>

        <section id="watches" class="inventory-section">
            <div class="section-header">
                <div>
                    <span class="section-kicker">Electronics Category</span>
                    <h2><i class="fa-solid fa-clock"></i> Smartwatches</h2>
                </div>
                <span class="item-count">6 Items</span>
            </div>
            <div class="product-grid">
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch1.jpg" alt="Apple Watch"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Apple</span><h3>Watch Series 9</h3><div class="meta"><span class="qty">Qty: 120</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch2.jpg" alt="Galaxy Watch"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Samsung</span><h3>Galaxy Watch 6</h3><div class="meta"><span class="qty">Qty: 80</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch3.jpg" alt="Garmin"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">Garmin</span><h3>Fenix 7 Solar</h3><div class="meta"><span class="qty warning">Qty: 06</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch4.jpg" alt="Fitbit"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Fitbit</span><h3>Versa 4</h3><div class="meta"><span class="qty">Qty: 25</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch_5.jpg" alt="Fossil"><span class="badge out-stock">Out of Stock</span></div>
                    <div class="details"><span class="brand">Fossil</span><h3>Gen 6 Hybrid</h3><div class="meta"><span class="qty danger">Qty: 0</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/smartwatch6.jpg" alt="Amazfit"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Amazfit</span><h3>GTR 4</h3><div class="meta"><span class="qty">Qty: 40</span></div></div>
                </div>
            </div>
        </section>   

        <section id="accessories" class="inventory-section">
            <div class="section-header">
                <div>
                    <span class="section-kicker">Electronics Category</span>
                    <h2><i class="fa-solid fa-keyboard"></i> Accessories</h2>
                </div>
                <span class="item-count">5 Items</span>
            </div>
            <div class="product-grid">
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/accessories1.jpg" alt="Headphones"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Boat</span><h3>Boat Headphones</h3><div class="meta"><span class="qty">Qty: 200</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/accessories2.jpg" alt="Sony"><span class="badge low-stock">Low Stock</span></div>
                    <div class="details"><span class="brand">Sony</span><h3>Boost charger 67W</h3><div class="meta"><span class="qty warning">Qty: 09</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/accessories3.jpg" alt="Covers"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">xiomi</span><h3>Silicon Covers</h3><div class="meta"><span class="qty">Qty: 45</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/accessories4.jpg" alt="Speakers"><span class="badge in-stock">In Stock</span></div>
                    <div class="details"><span class="brand">Noise</span><h3>Noise Smart Speaker</h3><div class="meta"><span class="qty">Qty: 60</span></div></div>
                </div>
                <div class="card scroll-reveal">
                    <div class="img-box"><img src="imagesdemo/accessories5.jpg" alt="powerBank"><span class="badge out-stock">Out of Stock</span></div>
                    <div class="details"><span class="brand">Realme</span><h3>Power Bank 10000mAh</h3><div class="meta"><span class="qty danger">Qty: 0</span></div></div>
                </div>
            </div>
        </section>

    </main>

<?php include __DIR__ . '/includes/marketing_footer.php'; ?>
