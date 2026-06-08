<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Sneakers Shop')); ?> - <?php echo $__env->yieldContent('title', 'Magazin de AdidaÈ™i'); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            min-height: 100%;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            line-height: 1.6;
            color: #111;
            background-color: #fff;
        }
        
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        /* Header */
        header {
            background: #ffffff;
            color: #111;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
            overflow: visible;
        }
        
        .top-bar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .top-bar-inner {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
            color: #111827;
        }

        .top-link-group {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .top-link-group a {
            color: #111827;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .top-link-group a:hover {
            color: #374151;
        }

        .top-link-separator {
            color: #d1d5db;
            font-weight: 600;
        }

        .header-main {
            position: relative;
            padding: 1rem 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .logo {
            margin-left: 1rem;
            font-size: 1.9rem;
            font-weight: 800;
            text-decoration: none;
            color: #111827;
            letter-spacing: -0.04em;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            justify-content: center;
            flex: 1;
        }

        .nav-item {
            position: static;
            overflow: visible;
        }

        .nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 0.9rem;
            color: #111827;
            text-decoration: none;
            font-weight: 700;
            border-radius: 0;
            transition: background 0.22s ease, color 0.22s ease;
        }

        /* Keeps hover active while moving from tab down to the full-width panel */
        .nav-link::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            width: 100vw;
            margin-left: -50vw;
            height: 3rem;
            display: none;
            z-index: 1001;
        }

        .nav-item:hover .nav-link::after,
        .nav-item:focus-within .nav-link::after {
            display: block;
        }

        .nav-link:hover {
            color: #111827;
            text-decoration: none;
            background: rgba(15, 23, 42, 0.04);
        }

        .nav-link.active {
            color: #111827;
            border-bottom: 2px solid #111827;
            padding-bottom: 0.75rem;
            background: transparent;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 50%;
            width: 100vw;
            min-width: 100vw;
            max-width: 100vw;
            margin-left: -50vw;
            padding: 2rem 5vw 2.5rem;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            border-radius: 0 0 24px 24px;
            box-shadow: 0 35px 80px rgba(15, 23, 42, 0.14);
            opacity: 0;
            transition: opacity 0.2s ease, transform 0.2s ease;
            pointer-events: none;
            z-index: 1000;
        }

        .nav-item:hover .dropdown-menu,
        .nav-item:focus-within .dropdown-menu {
            display: block;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .dropdown-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(180px, 1fr));
            gap: 1.75rem;
            align-items: start;
            width: min(1336px, 100%);
            margin: 0 auto;
        }

        .dropdown-column {
            display: grid;
            gap: 0.9rem;
        }

        .dropdown-title {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: #6b7280;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .dropdown-link {
            color: #111827;
            text-decoration: none;
            padding: 0.55rem 0.6rem;
            border-radius: 14px;
            transition: background 0.2s ease, color 0.2s ease;
            font-size: 0.95rem;
        }

        .dropdown-link:hover {
            background: #f8fafc;
            color: #111827;
        }

        .dropdown-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(180px, 1fr));
            gap: 1rem;
        }

        .dropdown-column {
            display: grid;
            gap: 0.75rem;
        }

        .dropdown-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #6b7280;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .dropdown-link {
            color: #111827;
            text-decoration: none;
            padding: 0.55rem 0.65rem;
            border-radius: 14px;
            transition: background 0.2s ease, color 0.2s ease;
            font-size: 0.95rem;
        }

        .dropdown-link:hover {
            background: #f8fafc;
            color: #111827;
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 9999px;
            padding: 0.35rem 0.85rem;
            min-width: 220px;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 180px;
            font-size: 0.95rem;
            color: #111827;
        }

        .search-box button {
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            font-size: 1rem;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f8fafc;
            color: #111827;
            text-decoration: none;
            transition: background 0.2s ease;
            font-size: 1rem;
        }

        .icon-btn:hover {
            background: #eef2ff;
        }
        
        /* Main Content */
        main {
            min-height: calc(100vh - 200px);
            padding: 2.5rem 0;
            background: #ffffff;
        }
        
        .page-section {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.06);
            padding: 2rem;
        }
        
        .hud-panel {
            position: sticky;
            top: 78px;
            z-index: 90;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0 1.2rem;
            margin-bottom: 1.5rem;
        }
        
        .hud-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .hud-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.35rem;
        }
        
        .hud-subtitle {
            color: #6b7280;
            font-size: 0.95rem;
        }
        
        .hud-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        
        .hud-pill,
        .hud-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.7rem 1rem;
            border-radius: 9999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s, border-color 0.2s, background 0.2s;
            font-size: 0.9rem;
        }
        
        .hud-pill:hover,
        .hud-chip:hover {
            transform: translateY(-1px);
            background: #f9fafb;
            border-color: #cbd5e1;
        }
        
        .hud-pill.active,
        .hud-chip.active {
            background: #111827;
            color: #ffffff;
            border-color: #111827;
        }
        
        .filters {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 18px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .filters form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #111827;
        }
        
        .form-group input,
        .form-group select {
            padding: 0.85rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            color: #111827;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #111827;
            background: #ffffff;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .product-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.06);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #f3f4f6;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.12);
        }
        
        .product-image {
            width: 100%;
            height: 240px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }
        
        .product-content {
            padding: 1.5rem;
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
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-decoration: none;
            color: #374151;
        }
        
        .pagination .active {
            background: #111827;
            color: white;
            border-color: #111827;
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-link-group">
                <a href="#">Find a Store</a>
                <span class="top-link-separator">|</span>
                <a href="#">Help</a>
                <span class="top-link-separator">|</span>
                <a href="#">Join Us</a>
                <span class="top-link-separator">|</span>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign Out</a>
                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;">
                        <?php echo csrf_field(); ?>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header>
        <div class="container header-main">
            <div class="header-content">
                <a href="<?php echo e(route('home')); ?>" class="logo">
                    Sneakers Shop
                </a>

                <nav class="header-nav">
                    <div class="nav-item">
                        <a href="<?php echo e(route('products.index')); ?>" class="nav-link">New</a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Highlights</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'new arrivals'])); ?>" class="dropdown-link">New Arrivals</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'best sellers'])); ?>" class="dropdown-link">Best Sellers</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'summer wear'])); ?>" class="dropdown-link">Summer Wear</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'streetwear'])); ?>" class="dropdown-link">Streetwear</a>
                                </div>
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Trending</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Jordan'])); ?>" class="dropdown-link">Jordan</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Running'])); ?>" class="dropdown-link">Running</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Lifestyle'])); ?>" class="dropdown-link">Lifestyle</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Basketball'])); ?>" class="dropdown-link">Basketball</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('products.index', ['browse' => 'Men'])); ?>" class="nav-link">Men</a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Shoes</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Men shoes'])); ?>" class="dropdown-link">All Shoes</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Jordan'])); ?>" class="dropdown-link">Jordan</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Running'])); ?>" class="dropdown-link">Running</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Football'])); ?>" class="dropdown-link">Football</a>
                                </div>
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Clothing</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Hoodies'])); ?>" class="dropdown-link">Hoodies</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Tracksuits'])); ?>" class="dropdown-link">Tracksuits</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'T-shirts'])); ?>" class="dropdown-link">Tops</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Shorts'])); ?>" class="dropdown-link">Shorts</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('products.index', ['browse' => 'Women'])); ?>" class="nav-link">Women</a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Highlights</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Women shoes'])); ?>" class="dropdown-link">All Shoes</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Training'])); ?>" class="dropdown-link">Training</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Lifestyle'])); ?>" class="dropdown-link">Lifestyle</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Fashion'])); ?>" class="dropdown-link">Matching Sets</a>
                                </div>
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Collections</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Girls'])); ?>" class="dropdown-link">New Arrivals</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Women sneakers'])); ?>" class="dropdown-link">Best Sellers</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Athleisure'])); ?>" class="dropdown-link">Athleisure</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('products.index', ['browse' => 'Kids'])); ?>" class="nav-link">Kids</a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Highlights</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Kids shoes'])); ?>" class="dropdown-link">All Kids</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Tennis'])); ?>" class="dropdown-link">Tennis</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Training'])); ?>" class="dropdown-link">Training</a>
                                </div>
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Categories</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Teens'])); ?>" class="dropdown-link">Teens</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Younger kids'])); ?>" class="dropdown-link">Younger Kids</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Toddler'])); ?>" class="dropdown-link">Baby & Toddler</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('products.index', ['browse' => 'Sport'])); ?>" class="nav-link">Sport</a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-column">
                                    <div class="dropdown-title">Sports</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Training'])); ?>" class="dropdown-link">Training</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Running'])); ?>" class="dropdown-link">Running</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Basketball'])); ?>" class="dropdown-link">Basketball</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Football'])); ?>" class="dropdown-link">Football</a>
                                </div>
                                <div class="dropdown-column">
                                    <div class="dropdown-title">More</div>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Gym'])); ?>" class="dropdown-link">Gym</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Golf'])); ?>" class="dropdown-link">Golf</a>
                                    <a href="<?php echo e(route('products.index', ['browse' => 'Skateboarding'])); ?>" class="dropdown-link">Skateboarding</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </nav>

                <div class="header-tools">
                    <form action="<?php echo e(route('products.index')); ?>" method="GET" class="search-box">
                        <button type="submit" aria-label="Search">&#128269;</button>
                        <input type="text" name="search" placeholder="Search" value="<?php echo e(request('search')); ?>">
                    </form>
                    <a href="<?php echo e(route('cart.index')); ?>" class="icon-btn" title="Cart">&#128722;</a>
                </div>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
    
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>