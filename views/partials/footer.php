<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold" style="color: #C89B52;">Jinsei Clothing</h5>
                <p class="text-muted small">Premium Japanese Streetwear. Quality meets style.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white-50"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-white-50"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-white-50"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="text-white-50"><i class="bi bi-youtube fs-5"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="/about" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li><a href="/contact" class="text-white-50 text-decoration-none">Contact</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold">Categories</h6>
                <ul class="list-unstyled small">
                    <?php
                    $cats = $this->db->query("SELECT * FROM categories LIMIT 5")->fetchAll();
                    foreach ($cats as $cat):
                        ?>
                        <li><a href="/products/catalog?category=<?= $cat['id'] ?>"
                                class="text-white-50 text-decoration-none"><?= htmlspecialchars($cat['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">Newsletter</h6>
                <p class="text-muted small">Subscribe for exclusive offers and updates.</p>
                <form action="/subscribe" method="post" class="d-flex">
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Your email"
                        required>
                    <button class="btn btn-sm" style="background: #C89B52; color: white;">Subscribe</button>
                </form>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="text-center text-muted small">
            &copy; <?= date('Y') ?> Jinsei Clothing. All rights reserved.
        </div>
    </div>
</footer>