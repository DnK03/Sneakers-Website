<?php $__env->startSection('title', 'Produse'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .search-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        background: #f7fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .search-bar a {
        color: #111827;
        text-decoration: none;
        font-weight: 700;
    }

    .search-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .search-header h1 {
        font-size: clamp(2.5rem, 3.5vw, 3.5rem);
        margin: 0;
        font-weight: 900;
        letter-spacing: -0.04em;
    }

    .search-header p {
        margin: 0.75rem 0 0;
        color: #475569;
        font-size: 1rem;
    }

    .search-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-actions button {
        border: 1px solid #cbd5e0;
        border-radius: 9999px;
        background: white;
        padding: 0.8rem 1rem;
        color: #111827;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .search-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 1.5rem;
        align-items: start;
        transition: grid-template-columns 0.3s ease;
    }

    .search-layout.filters-hidden {
        grid-template-columns: 1fr;
    }

    .search-layout.filters-hidden .sidebar {
        display: none;
    }

    .sidebar {
        max-height: calc(100vh - 220px);
        overflow-y: auto;
        padding-right: 0.5rem;
    }

    #products-content {
        padding-right: 0.5rem;
    }

    .sidebar-card {
        background: white;
        border-radius: 26px;
        padding: 1.75rem;
        box-shadow: 0 20px 70px rgba(15, 23, 42, 0.08);
        border: 1px solid #f0f4f8;
    }

    .sidebar-card h2 {
        font-size: 1rem;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #6b7280;
        margin-bottom: 1rem;
    }

    .sidebar-card label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 700;
        color: #111827;
    }

    .sidebar-card input,
    .sidebar-card select {
        width: 100%;
        padding: 0.85rem 1rem;
        border-radius: 16px;
        border: 1px solid #d2d6dc;
        margin-bottom: 1rem;
        background: #f8fafc;
    }

    .sidebar-card .filter-group {
        margin-bottom: 1.5rem;
    }

    .filter-actions {
        margin-top: 0.25rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e8edf3;
        display: grid;
        gap: 0.75rem;
    }

    .btn-apply-filters {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 1rem 1.35rem;
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #ffffff;
        background: linear-gradient(135deg, #111827 0%, #1e293b 100%);
        border: none;
        border-radius: 9999px;
        cursor: pointer;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .btn-apply-filters svg {
        width: 1.05rem;
        height: 1.05rem;
        flex-shrink: 0;
        opacity: 0.95;
    }

    .btn-apply-filters:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.26);
        background: linear-gradient(135deg, #0f172a 0%, #111827 100%);
    }

    .btn-apply-filters:active {
        transform: translateY(0);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
    }

    .btn-clear-filters {
        display: block;
        text-align: center;
        font-size: 0.88rem;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        padding: 0.35rem 0.5rem;
        border-radius: 9999px;
        transition: color 0.2s ease, background 0.2s ease;
    }

    .btn-clear-filters:hover {
        color: #111827;
        background: #f8fafc;
    }

    .sidebar-card .tag-list {
        display: grid;
        gap: 0.75rem;
    }

    .sidebar-card .tag-list a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.85rem 1rem;
        border-radius: 9999px;
        background: #f8fafc;
        color: #111827;
        text-decoration: none;
        border: 1px solid transparent;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .sidebar-card .tag-list a:hover,
    .sidebar-card .tag-list a.active {
        background: #ffffff;
        border-color: #cbd5e0;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .product-card {
        background: white;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 25px 80px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid #f1f5f9;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 30px 90px rgba(15, 23, 42, 0.12);
    }

    .product-image {
        width: 100%;
        min-height: 320px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-content h3 {
        margin: 0.75rem 0 0.5rem;
        font-size: 1.15rem;
        font-weight: 800;
        color: #111827;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 1rem;
        color: #475569;
        font-size: 0.95rem;
    }

    .product-price {
        font-size: 1.45rem;
        font-weight: 800;
        color: #111827;
        margin: 0.75rem 0;
    }

    .product-stock {
        color: #48bb78;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .product-card .btn {
        width: 100%;
        text-align: center;
        padding: 0.95rem 1rem;
        background: #111827;
        color: #ffffff;
        border-radius: 9999px;
        border: none;
        display: inline-flex;
        justify-content: center;
        transition: background 0.2s ease;
    }

    .product-card .btn:hover {
        background: #0f172a;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.75rem 1rem;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        text-decoration: none;
        color: #2d3748;
    }

    .pagination .active {
        background: #111827;
        color: white;
        border-color: #111827;
    }

    @media (max-width: 1080px) {
        .search-layout {
            grid-template-columns: 1fr;
        }

        .sidebar {
            position: static;
        }
    }

    @media (max-width: 680px) {
        .search-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .search-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-12">
    <div class="search-bar">
        <div>
            <p class="text-sm font-semibold tracking-[0.25em] text-slate-600 uppercase">Shop all new arrivals</p>
        </div>
        <a href="<?php echo e(route('products.index')); ?>">Shop</a>
    </div>

    <div class="search-header">
        <div>
            <h1>New Trainers & Gear</h1>
            <p><?php echo e($products->total()); ?> products available</p>
        </div>

        <div class="search-actions">
            <button type="button" id="toggle-filters">Hide Filters</button>
        </div>
    </div>

    <div class="search-layout">
        <aside class="sidebar">
            <div class="sidebar-card">
                <h2>Filters</h2>
                <form method="GET" action="<?php echo e(route('products.index')); ?>" id="search-form">
                    <div class="filter-group">
                        <label for="search">Search</label>
                        <input id="search" name="search" type="text" value="<?php echo e(request('search')); ?>" placeholder="Search products...">
                    </div>

                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>" <?php echo e(request()->query('category') == $cat->id || request()->query('category') == $cat->slug ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="brand">Brand</label>
                        <select id="brand" name="brand">
                            <option value="">All Brands</option>
                            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($brand); ?>" <?php echo e(request('brand') == $brand ? 'selected' : ''); ?>><?php echo e($brand); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="color">Color</label>
                        <select id="color" name="color">
                            <option value="">All Colors</option>
                            <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($color); ?>" <?php echo e(request('color') == $color ? 'selected' : ''); ?>><?php echo e($color); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="min_price">Min Price</label>
                        <input id="min_price" name="min_price" type="number" value="<?php echo e(request('min_price')); ?>" placeholder="0" step="0.01">
                    </div>

                    <div class="filter-group">
                        <label for="max_price">Max Price</label>
                        <input id="max_price" name="max_price" type="number" value="<?php echo e(request('max_price')); ?>" placeholder="1000" step="0.01">
                    </div>

                    <div class="filter-actions">
                        <button class="btn-apply-filters" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>
                            Apply Filters
                        </button>
                        <?php if(request()->hasAny(['search', 'browse', 'category', 'brand', 'color', 'min_price', 'max_price'])): ?>
                            <a href="<?php echo e(route('products.index')); ?>" class="btn-clear-filters">Clear all filters</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

        </aside>

        <div id="products-content">
            <?php if($products->count() > 0): ?>
                <div class="products-grid">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="product-card">
                            <a href="<?php echo e(route('products.show', $product)); ?>">
                                <div class="product-image">
                                    <?php if($product->image_url): ?>
                                        <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span>No Image</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="product-content">
                                <div class="product-meta">
                                    <span><?php echo e($product->brand); ?></span>
                                    <span class="product-stock"><?php echo e($product->stock > 0 ? 'In stock' : 'Sold out'); ?></span>
                                </div>
                                <h3><?php echo e($product->name); ?></h3>
                                <p class="text-sm text-slate-500"><?php echo e(optional($product->category)->name); ?></p>
                                <div class="product-price">$<?php echo e(number_format($product->price, 2)); ?></div>
                                <a href="<?php echo e(route('products.show', $product)); ?>" class="btn">View product</a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="pagination">
                    <?php echo e($products->links()); ?>

                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 3rem; background: white; border-radius: 10px;">
                    No products matched your search criteria.
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.getElementById('toggle-filters');
        const layout = document.querySelector('.search-layout');
        const form = document.getElementById('search-form');
        const results = document.getElementById('products-content');

        if (button && layout) {
            button.addEventListener('click', function() {
                layout.classList.toggle('filters-hidden');
                button.textContent = layout.classList.contains('filters-hidden') ? 'Show Filters' : 'Hide Filters';
            });
        }

        function serializeForm(formElement) {
            const params = new URLSearchParams();
            new FormData(formElement).forEach((value, key) => {
                if (value !== '') {
                    params.append(key, value);
                }
            });
            return params.toString();
        }

        async function fetchResults(url, pushState = true) {
            try {
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newResults = doc.getElementById('products-content');

                if (newResults && results) {
                    results.innerHTML = newResults.innerHTML;
                }

                if (pushState) {
                    window.history.pushState({}, '', url);
                }
            } catch (error) {
                console.error('Failed to fetch filtered products:', error);
            }
        }

        if (form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const query = serializeForm(form);
                const url = `${form.action}${query ? '?' + query : ''}`;
                fetchResults(url);
            });
        }

        document.addEventListener('click', function(event) {
            const paginationLink = event.target.closest('.pagination a');
            if (paginationLink) {
                event.preventDefault();
                fetchResults(paginationLink.href);
            }
        });

        window.addEventListener('popstate', function() {
            fetchResults(window.location.href, false);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/products/index.blade.php ENDPATH**/ ?>