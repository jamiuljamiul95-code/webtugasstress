<!-- Hero Section -->
<section class="hero-section mt-4" style="background: linear-gradient(135deg, #1a1a2e, #16213e);">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-6 text-white">
                <h1 class="hero-title">Premium Japanese Streetwear</h1>
                <p class="hero-subtitle mt-3">Discover the perfect blend of traditional Japanese aesthetics and modern
                    streetwear fashion.</p>
                <div class="mt-4">
                    <a href="/products/catalog" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-right"></i> Shop Now
                    </a>
                    <a href="/about" class="btn btn-outline-light btn-lg ms-2">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <img src="/assets/images/hero-fashion.jpg" alt="Fashion" class="img-fluid rounded-4"
                    style="max-height: 450px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Shop by Category</h2>
            <p class="section-subtitle">Find your style with our curated collections</p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-3">
                    <a href="/products/catalog?category=<?= $cat['id'] ?>" class="text-decoration-none">
                        <div class="category-card" data-aos="fade-up">
                            <div class="category-icon">
                                <i class="bi bi-<?= $cat['icon'] ?? 'tag' ?>"></i>
                            </div>
                            <div class="category-name"><?= htmlspecialchars($cat['name']) ?></div>
                            <div class="product-count"><?= $cat['product_count'] ?? 0 ?> Products</div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle">Fresh drops, just arrived</p>
            </div>
            <a href="/products/catalog?sort=newest" class="btn btn-outline-primary">View All</a>
        </div>
        <div class="row g-4">
            <?php foreach ($newArrivals as $product): ?>
                <div class="col-6 col-md-3">
                    <?php $this->partial('product-card', ['product' => $product]); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="section-title">Best Sellers</h2>
                <p class="section-subtitle">Most popular items this season</p>
            </div>
            <a href="/products/catalog?sort=popular" class="btn btn-outline-primary">View All</a>
        </div>
        <div class="row g-4">
            <?php foreach ($bestSellers as $product): ?>
                <div class="col-6 col-md-3">
                    <?php $this->partial('product-card', ['product' => $product]); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Flash Sale -->
<?php if (!empty($flashSales)): ?>
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title text-white">🔥 Flash Sale</h2>
                <p class="section-subtitle text-muted">Limited time offers - grab them before they're gone!</p>
            </div>
            <div class="row g-4">
                <?php foreach ($flashSales as $product): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <?php $this->partial('product-card', ['product' => $product]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Newsletter -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h3 class="fw-bold">Subscribe to Our Newsletter</h3>
                <p class="text-muted">Get exclusive offers, new arrivals, and style inspiration.</p>
                <form action="/subscribe" method="post" class="d-flex gap-2">
                    <input type="email" name="email" class="form-control form-control-lg"
                        placeholder="Your email address" required>
                    <button class="btn btn-primary btn-lg" type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>