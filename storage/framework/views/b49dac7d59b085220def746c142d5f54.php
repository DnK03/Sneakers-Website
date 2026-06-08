

<?php $__env->startSection('styles'); ?>
<style>
.hero-banner {
    position: relative;
    min-height: 78vh;
    background: url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    display: flex;
    align-items: flex-end;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 30px 90px rgba(15, 23, 42, 0.14);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.44), rgba(255,255,255,0.92));
}

.hero-content {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 780px;
    padding: 4.5rem 3rem 3.5rem;
}

.hero-eyebrow {
    text-transform: uppercase;
    letter-spacing: 0.24em;
    font-size: 0.78rem;
    color: #6b7280;
    margin-bottom: 1rem;
}

.hero-title {
    font-size: clamp(3.5rem, 5vw, 6rem);
    line-height: 0.92;
    font-weight: 900;
    letter-spacing: -0.08em;
    color: #111827;
    margin-bottom: 1rem;
}

.hero-copy {
    font-size: 1rem;
    max-width: 540px;
    color: #475569;
    margin-bottom: 2rem;
}

.hero-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.hero-actions .btn {
    border-radius: 9999px;
    padding: 1rem 2rem;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
    border: 1px solid transparent;
}

.hero-actions .btn:first-child {
    background: #111827;
    color: #ffffff;
}

.hero-actions .btn:first-child:hover {
    background: #0f172a;
}

.hero-actions .btn-secondary {
    background: #ffffff;
    color: #111827;
    border-color: rgba(15, 23, 42, 0.1);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
}

.hero-actions .btn-secondary:hover {
    background: #f8fafc;
}

.featured-header h2 {
    font-size: 2rem;
    font-weight: 900;
    color: #111827;
}

.featured-header p {
    color: #6b7280;
    font-size: 0.95rem;
}

.grid-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.75rem;
}

.featured-card {
    background: #ffffff;
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid #f3f4f6;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none;
    color: inherit;
}

.featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 24px 70px rgba(15, 23, 42, 0.12);
}

.featured-image {
    width: 100%;
    min-height: 320px;
    background-size: cover;
    background-position: center;
}

.featured-info {
    padding: 1.5rem;
}

.featured-brand {
    font-size: 0.82rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #6b7280;
    margin-bottom: 0.65rem;
    font-weight: 700;
}

.featured-name {
    font-size: 1.1rem;
    font-weight: 800;
    color: #111827;
    margin-bottom: 0.75rem;
}

.featured-meta {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    align-items: center;
    color: #475569;
    font-size: 0.95rem;
}

.featured-section {
    margin-top: 4rem;
}

.collections-section {
    margin-top: 5rem;
    padding-bottom: 1rem;
}

.collections-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.5rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.collections-eyebrow {
    text-transform: uppercase;
    letter-spacing: 0.22em;
    font-size: 0.72rem;
    font-weight: 700;
    color: #6b7280;
    margin-bottom: 0.65rem;
}

.collections-head h2 {
    font-size: clamp(2rem, 3vw, 2.75rem);
    font-weight: 900;
    letter-spacing: -0.04em;
    color: #111827;
    line-height: 1.05;
}

.collections-head p {
    color: #64748b;
    font-size: 1rem;
    max-width: 420px;
    margin-top: 0.75rem;
}

.collections-head-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.85rem 1.35rem;
    border-radius: 9999px;
    border: 1px solid #e2e8f0;
    color: #111827;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    white-space: nowrap;
}

.collections-head-link:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}

.collections-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    grid-template-rows: repeat(2, minmax(220px, 1fr));
    gap: 1.25rem;
    min-height: 520px;
}

.collection-card {
    position: relative;
    border-radius: 28px;
    overflow: hidden;
    text-decoration: none;
    color: #ffffff;
    box-shadow: 0 28px 70px rgba(15, 23, 42, 0.12);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
}

.collection-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 36px 90px rgba(15, 23, 42, 0.18);
}

.collection-card--hero {
    grid-column: 1 / 8;
    grid-row: 1 / 3;
}

.collection-card--stack-a {
    grid-column: 8 / 13;
    grid-row: 1;
}

.collection-card--stack-b {
    grid-column: 8 / 13;
    grid-row: 2;
}

.collection-card__media {
    position: absolute;
    inset: 0;
    background-color: #1e293b;
    transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}

.collection-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

.collection-card:hover .collection-card__media {
    transform: scale(1.06);
}

.collection-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        145deg,
        rgba(15, 23, 42, 0.15) 0%,
        rgba(15, 23, 42, 0.35) 45%,
        rgba(15, 23, 42, 0.78) 100%
    );
}

.collection-card--hero .collection-card__overlay {
    background: linear-gradient(
        160deg,
        rgba(15, 23, 42, 0.05) 0%,
        rgba(15, 23, 42, 0.25) 40%,
        rgba(15, 23, 42, 0.82) 100%
    );
}

.collection-card__body {
    position: relative;
    z-index: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 2rem;
}

.collection-card--hero .collection-card__body {
    padding: 2.5rem;
}

.collection-card__tag {
    display: inline-block;
    align-self: flex-start;
    padding: 0.4rem 0.85rem;
    margin-bottom: 0.85rem;
    border-radius: 9999px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.28);
    backdrop-filter: blur(8px);
}

.collection-card h3 {
    font-size: clamp(1.5rem, 2.2vw, 2.25rem);
    font-weight: 900;
    letter-spacing: -0.03em;
    line-height: 1.05;
    margin-bottom: 0.5rem;
}

.collection-card--hero h3 {
    font-size: clamp(2rem, 3vw, 3rem);
    max-width: 10ch;
}

.collection-card__desc {
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.82);
    margin-bottom: 1.25rem;
    max-width: 28ch;
}

.collection-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    align-self: flex-start;
    padding: 0.9rem 1.35rem;
    border-radius: 9999px;
    background: #ffffff;
    color: #111827;
    font-size: 0.88rem;
    font-weight: 700;
    transition: background 0.2s ease, gap 0.2s ease;
}

.collection-card:hover .collection-card__cta {
    gap: 0.75rem;
}

.collection-card__cta svg {
    width: 1rem;
    height: 1rem;
    transition: transform 0.2s ease;
}

.collection-card:hover .collection-card__cta svg {
    transform: translateX(3px);
}

@media (max-width: 960px) {
    .collections-grid {
        grid-template-columns: 1fr;
        grid-template-rows: auto;
        min-height: 0;
    }

    .collection-card--hero,
    .collection-card--stack-a,
    .collection-card--stack-b {
        grid-column: 1;
        grid-row: auto;
        min-height: 320px;
    }

    .collection-card--hero {
        min-height: 400px;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-banner">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">New arrivals</div>
        <h1 class="hero-title">Just Do It</h1>
        <p class="hero-copy">Discover the latest sneaker styles in a crisp white shopping experience built for speed and style.</p>
        <div class="hero-actions">
            <a href="<?php echo e(route('products.index', ['browse' => 'Men'])); ?>" class="btn">Shop Men</a>
            <a href="<?php echo e(route('products.index', ['browse' => 'Women'])); ?>" class="btn btn-secondary">Shop Women</a>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="featured-header">
        <div>
            <h2>Featured Sneakers</h2>
            <p>A curated collection of top styles for your next drop.</p>
        </div>
    </div>

    <div class="grid-cards">
        <?php $__currentLoopData = $products->random(min(8, $products->count())); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.show', $product)); ?>" class="featured-card">
                <div class="featured-image" style="background-image: url('<?php echo e($product->image_url ?: 'https://via.placeholder.com/800x800?text=Sneaker'); ?>');"></div>
                <div class="featured-info">
                    <div class="featured-brand"><?php echo e($product->brand); ?></div>
                    <div class="featured-name"><?php echo e($product->name); ?></div>
                    <div class="featured-meta">
                        <span><?php echo e(number_format($product->price, 2)); ?> RON</span>
                        <span><?php echo e($product->stock > 0 ? 'In stoc' : 'Epuizat'); ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="collections-section">
    <div class="collections-head">
        <div>
            <p class="collections-eyebrow">Shop by style</p>
            <h2>Built for every move</h2>
            <p>From the track to the street — find your next pair in curated collections.</p>
        </div>
        <a href="<?php echo e(route('products.index')); ?>" class="collections-head-link">
            View all products
            <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="collections-grid">
        <a href="<?php echo e(route('products.index', ['category' => 'running'])); ?>" class="collection-card collection-card--hero">
            <div class="collection-card__media">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1400&q=80" alt="Running sneakers">
            </div>
            <div class="collection-card__overlay"></div>
            <div class="collection-card__body">
                <span class="collection-card__tag">Running</span>
                <h3>Stride further</h3>
                <p class="collection-card__desc">Lightweight pairs built for speed, cushion, and long miles.</p>
                <span class="collection-card__cta">
                    Shop running
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        <a href="<?php echo e(route('products.index', ['browse' => 'Women'])); ?>" class="collection-card collection-card--stack-a">
            <div class="collection-card__media">
                <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1200&q=80" alt="Women's sneakers collection" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=1200&q=80';">
            </div>
            <div class="collection-card__overlay"></div>
            <div class="collection-card__body">
                <span class="collection-card__tag">Women</span>
                <h3>Women's collection</h3>
                <span class="collection-card__cta">
                    Shop women
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        <a href="<?php echo e(route('products.index', ['category' => 'basketball'])); ?>" class="collection-card collection-card--stack-b">
            <div class="collection-card__media">
                <img src="https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?auto=format&fit=crop&w=1200&q=80" alt="Basketball sneakers">
            </div>
            <div class="collection-card__overlay"></div>
            <div class="collection-card__body">
                <span class="collection-card__tag">Basketball</span>
                <h3>Court ready</h3>
                <span class="collection-card__cta">
                    Shop basketball
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/home.blade.php ENDPATH**/ ?>