<div class="container py-4">
    <h1 class="mb-4">Product Catalog</h1>

    <div class="row">
        <!-- Filters -->
        <div class="col-lg-3">
            <div class="card p-3 sticky-top" style="top: 80px;">
                <h5 class="fw-bold">Filters</h5>
                <hr>

                <form action="/products/catalog" method="get">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Search</label>
                        <input type="text" name="search" class="form-control" value="<?= $search ?? '' ?>"
                            placeholder="Search products...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($categoryId ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" placeholder="Min"
                                    value="<?= $minPrice ?? '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" placeholder="Max"
                                    value="<?= $maxPrice ?? '' ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Apply Filters
                    </button>

                    <a href="/products/catalog" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </form>
            </div>
        </div>

        <!-- Products -->
        <div class="col-lg-9">
            <!-- Sort and Count -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted"><?= $totalProducts ?? 0 ?> products found</span>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" onchange="window.location.href=this.value"
                        style="width: auto;">
                        <option value="/products/catalog?sort=newest" <?= ($sort ?? '') == 'newest' ? 'selected' : '' ?>>
                            Newest</option>
                        <option value="/products/catalog?sort=popular" <?= ($sort ?? '') == 'popular' ? 'selected' : '' ?>>
                            Popular</option>
                        <option value="/products/catalog?sort=price_low" <?= ($sort ?? '') == 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="/products/catalog?sort=price_high" <?= ($sort ?? '') == 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (!empty($products)): ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-6 col-md-4">
                            <?php $this->partial('product-card', ['product' => $product]); ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if (($totalPages ?? 1) > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= ($currentPage ?? 1) <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= ($currentPage ?? 1) - 1 ?>">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= ($totalPages ?? 1); $i++): ?>
                                <li class="page-item <?= ($currentPage ?? 1) == $i ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= ($currentPage ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= ($currentPage ?? 1) + 1 ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No products found</h4>
                    <p class="text-muted">Try adjusting your filters or search terms.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>