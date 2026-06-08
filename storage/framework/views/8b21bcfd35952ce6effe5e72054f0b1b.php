<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .product-page-back {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 1.5rem;
        color: #111827;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .product-page-back:hover {
        color: #4b5563;
    }

    .product-showcase {
        display: grid;
        grid-template-columns: 88px minmax(0, 1fr) minmax(320px, 420px);
        gap: 2rem;
        align-items: start;
        margin-bottom: 4rem;
    }

    .gallery-thumbs {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .gallery-thumb {
        width: 88px;
        height: 88px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0;
        background: #f9fafb;
        cursor: pointer;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .gallery-thumb.is-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d1d5db;
        font-size: 1.25rem;
    }

    .gallery-thumb.is-active {
        border-color: #111827;
        box-shadow: 0 0 0 1px #111827;
    }

    .gallery-main {
        background: #f9fafb;
        border-radius: 12px;
        min-height: 520px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .gallery-main img {
        width: 100%;
        max-height: 620px;
        object-fit: contain;
        display: block;
    }

    .gallery-main-placeholder {
        font-size: 5rem;
        color: #d1d5db;
    }

    .product-purchase {
        padding-top: 0.25rem;
    }

    .product-purchase h1 {
        font-size: clamp(1.75rem, 2.5vw, 2.25rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #111827;
        line-height: 1.15;
        margin: 0 0 0.5rem;
    }

    .product-purchase-category {
        color: #6b7280;
        font-size: 1rem;
        margin-bottom: 1rem;
    }

    .product-purchase-price {
        font-size: 1.35rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 1.75rem;
    }

    .picker-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.85rem;
        font-weight: 700;
        font-size: 1rem;
        color: #111827;
    }

    .picker-label span {
        font-weight: 500;
        font-size: 0.88rem;
        color: #6b7280;
    }

    .color-swatches {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .color-swatch {
        width: 72px;
        height: 72px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0;
        background: #f9fafb;
        cursor: pointer;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .color-swatch img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .color-swatch.is-active {
        border-color: #111827;
        box-shadow: 0 0 0 1px #111827;
    }

    .size-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
        margin-bottom: 2rem;
    }

    .size-option {
        min-height: 48px;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        background: #fff;
        color: #111827;
        font-size: 0.92rem;
        font-weight: 500;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }

    .size-option:hover:not(:disabled):not(.is-unavailable) {
        border-color: #9ca3af;
    }

    .size-option.is-active {
        border-color: #111827;
        box-shadow: inset 0 0 0 1px #111827;
        font-weight: 700;
    }

    .size-option.is-unavailable,
    .size-option:disabled {
        color: #d1d5db;
        background: #fafafa;
        cursor: not-allowed;
        text-decoration: line-through;
    }

    .selected-color-name,
    .selected-size-name {
        font-weight: 500;
        color: #6b7280;
    }

    .add-to-cart-form {
        margin-top: 0.5rem;
    }

    .btn-add-cart {
        width: 100%;
        padding: 1.1rem 1.5rem;
        border: none;
        border-radius: 9999px;
        background: #111827;
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .btn-add-cart:hover {
        background: #0f172a;
        transform: translateY(-1px);
    }

    .btn-add-cart:disabled {
        background: #9ca3af;
        cursor: not-allowed;
        transform: none;
    }

    .stock-note {
        margin-top: 1rem;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .login-prompt {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
    }

    .product-description {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
        color: #475569;
        line-height: 1.7;
    }

    .related-products {
        margin-top: 2rem;
    }

    .related-products h2 {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        color: #111827;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .related-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.06);
        text-decoration: none;
        color: inherit;
    }

    .related-card-image {
        height: 200px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .related-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .related-card-body {
        padding: 1rem 1.25rem 1.25rem;
    }

    @media (max-width: 1080px) {
        .product-showcase {
            grid-template-columns: 72px minmax(0, 1fr);
        }

        .product-purchase {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 720px) {
        .product-showcase {
            grid-template-columns: 1fr;
        }

        .gallery-thumbs {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 0.25rem;
        }

        .gallery-thumb {
            flex: 0 0 72px;
            width: 72px;
            height: 72px;
        }

        .gallery-main {
            min-height: 360px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('products.index')); ?>" class="product-page-back">← Back to products</a>

<div class="product-showcase" id="product-showcase"
     data-main-image="<?php echo e($product->image_url); ?>"
     data-product-url="<?php echo e(route('products.show', $product)); ?>">
    <div class="gallery-thumbs" role="tablist" aria-label="Product images">
        <?php $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $imageUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button"
                    class="gallery-thumb <?php echo e($index === 0 ? 'is-active' : ''); ?> <?php echo e($imageUrl ? '' : 'is-empty'); ?>"
                    data-gallery-index="<?php echo e($index); ?>"
                    data-image="<?php echo e($imageUrl); ?>"
                    aria-label="View image <?php echo e($index + 1); ?>"
                    <?php echo e($index === 0 ? 'aria-selected=true' : ''); ?>>
                <?php if($imageUrl): ?>
                    <img src="<?php echo e($imageUrl); ?>" alt="">
                <?php else: ?>
                    —
                <?php endif; ?>
            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="gallery-main" id="gallery-main">
        <?php if($product->image_url): ?>
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" id="gallery-main-image">
        <?php else: ?>
            <span class="gallery-main-placeholder" id="gallery-main-placeholder">👟</span>
        <?php endif; ?>
    </div>

    <div class="product-purchase">
        <h1><?php echo e($product->name); ?></h1>
        <p class="product-purchase-category"><?php echo e($product->category->name); ?> Shoes</p>
        <p class="product-purchase-price"><?php echo e(number_format($product->price, 2)); ?> RON</p>

        <?php if($colorVariants->count() > 1): ?>
        <div class="picker-label">
            Select Colour
            <span class="selected-color-name" id="selected-color-name"><?php echo e($product->color); ?></span>
        </div>

        <div class="color-swatches" role="list" aria-label="Available colours">
            <?php $__currentLoopData = $colorVariants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button"
                        class="color-swatch <?php echo e(strtolower(trim($variant->color ?? '')) === strtolower(trim($product->color ?? '')) ? 'is-active' : ''); ?>"
                        data-color-name="<?php echo e($variant->color); ?>"
                        data-image="<?php echo e($variant->image_url); ?>"
                        data-product-id="<?php echo e($variant->id); ?>"
                        data-url="<?php echo e(route('products.show', $variant)); ?>"
                        title="<?php echo e($variant->color); ?>"
                        aria-label="<?php echo e($variant->color); ?>">
                    <?php if($variant->image_url): ?>
                        <img src="<?php echo e($variant->image_url); ?>" alt="<?php echo e($variant->color); ?>">
                    <?php else: ?>
                        <span style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:1.5rem;">👟</span>
                    <?php endif; ?>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <div class="picker-label">
            Select Size
            <span class="selected-size-name" id="selected-size-label">EU <?php echo e($product->size); ?></span>
        </div>

        <div class="size-grid" role="list" aria-label="Available sizes">
            <?php $__currentLoopData = $availableSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $sizeProduct = $sizeVariants->get((string) $size);
                    $isCurrent = (string) $product->size === (string) $size;
                    $isAvailable = $sizeProduct && $sizeProduct->stock > 0;
                ?>
                <button type="button"
                        class="size-option <?php echo e($isCurrent ? 'is-active' : ''); ?> <?php echo e(!$isAvailable ? 'is-unavailable' : ''); ?>"
                        data-size="<?php echo e($size); ?>"
                        data-product-id="<?php echo e($sizeProduct?->id); ?>"
                        data-add-url="<?php echo e($sizeProduct ? route('cart.add', $sizeProduct) : ''); ?>"
                        data-show-url="<?php echo e($sizeProduct ? route('products.show', $sizeProduct) : ''); ?>"
                        data-stock="<?php echo e($sizeProduct?->stock ?? 0); ?>"
                        <?php echo e(!$isAvailable ? 'disabled' : ''); ?>

                        aria-label="Size EU <?php echo e($size); ?><?php echo e(!$isAvailable ? ', unavailable' : ''); ?>">
                    EU <?php echo e($size); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($product->stock > 0): ?>
            <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="add-to-cart-form" id="add-to-cart-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-add-cart">Add to Bag</button>
                </form>
                <p class="stock-note" id="stock-note"><?php echo e($product->stock); ?> in stock · Size EU <?php echo e($product->size); ?></p>
            <?php else: ?>
                <div class="login-prompt">
                    Please <a href="<?php echo e(route('login')); ?>" style="color:#111827;font-weight:700;">sign in</a> to add this item to your bag.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <button type="button" class="btn-add-cart" disabled>Sold Out</button>
        <?php endif; ?>

        <div class="product-description">
            <?php echo e($product->description); ?>

        </div>
    </div>
</div>

<?php if($relatedProducts->count() > 0): ?>
<div class="related-products">
    <h2>You may also like</h2>
    <div class="products-grid">
        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.show', $relatedProduct)); ?>" class="related-card">
                <div class="related-card-image">
                    <?php if($relatedProduct->image_url): ?>
                        <img src="<?php echo e($relatedProduct->image_url); ?>" alt="<?php echo e($relatedProduct->name); ?>">
                    <?php else: ?>
                        👟
                    <?php endif; ?>
                </div>
                <div class="related-card-body">
                    <div style="color:#6b7280;font-size:0.85rem;font-weight:600;"><?php echo e($relatedProduct->brand); ?></div>
                    <h3 style="font-size:1.05rem;font-weight:800;margin:0.35rem 0;"><?php echo e($relatedProduct->name); ?></h3>
                    <p style="font-weight:700;margin:0;"><?php echo e(number_format($relatedProduct->price, 2)); ?> RON</p>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainImage = document.getElementById('gallery-main-image');
    const mainPlaceholder = document.getElementById('gallery-main-placeholder');
    const mainWrap = document.getElementById('gallery-main');
    const colorNameEl = document.getElementById('selected-color-name');

    function setMainImage(url) {
        if (!url) return;

        if (mainImage) {
            mainImage.src = url;
            mainImage.style.display = 'block';
            if (mainPlaceholder) mainPlaceholder.style.display = 'none';
        } else {
            const img = document.createElement('img');
            img.id = 'gallery-main-image';
            img.src = url;
            img.alt = '';
            mainWrap.innerHTML = '';
            mainWrap.appendChild(img);
        }
    }

    document.querySelectorAll('.gallery-thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.gallery-thumb').forEach(function (t) {
                t.classList.remove('is-active');
                t.removeAttribute('aria-selected');
            });
            thumb.classList.add('is-active');
            thumb.setAttribute('aria-selected', 'true');

            const image = thumb.dataset.image;
            if (image) {
                setMainImage(image);
            }
        });
    });

    const currentProductId = <?php echo e($product->id); ?>;

    document.querySelectorAll('.color-swatch').forEach(function (swatch) {
        swatch.addEventListener('click', function () {
            const productId = parseInt(swatch.dataset.productId, 10);
            const url = swatch.dataset.url;
            const image = swatch.dataset.image;
            const colorName = swatch.dataset.colorName;

            if (productId !== currentProductId && url) {
                window.location.href = url;
                return;
            }

            if (colorNameEl && colorName) {
                colorNameEl.textContent = colorName;
            }

            document.querySelectorAll('.color-swatch').forEach(function (s) {
                s.classList.remove('is-active');
            });
            swatch.classList.add('is-active');

            if (image) {
                setMainImage(image);
                const firstThumb = document.querySelector('.gallery-thumb');
                if (firstThumb) {
                    firstThumb.dataset.image = image;
                    const thumbImg = firstThumb.querySelector('img');
                    if (thumbImg) {
                        thumbImg.src = image;
                    }
                    firstThumb.classList.remove('is-empty');
                }
            }
        });
    });

    const addToCartForm = document.getElementById('add-to-cart-form');
    const stockNoteEl = document.getElementById('stock-note');
    const selectedSizeEl = document.getElementById('selected-size-label');

    document.querySelectorAll('.size-option:not(:disabled)').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const productId = parseInt(btn.dataset.productId, 10);
            const addUrl = btn.dataset.addUrl;
            const showUrl = btn.dataset.showUrl;
            const sizeLabel = btn.dataset.size;
            const stock = parseInt(btn.dataset.stock, 10);

            document.querySelectorAll('.size-option').forEach(function (b) {
                b.classList.remove('is-active');
            });
            btn.classList.add('is-active');

            if (selectedSizeEl && sizeLabel) {
                selectedSizeEl.textContent = 'EU ' + sizeLabel;
            }

            if (stockNoteEl && !Number.isNaN(stock)) {
                stockNoteEl.textContent = stock + ' in stock · Size EU ' + sizeLabel;
            }

            if (addToCartForm && addUrl) {
                addToCartForm.action = addUrl;
            }

            if (productId !== currentProductId && showUrl) {
                window.history.replaceState({}, '', showUrl);
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/products/show.blade.php ENDPATH**/ ?>