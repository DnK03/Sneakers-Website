<?php $__env->startSection('title', 'Detalii Comandă #' . $order->id); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .order-detail {
        background: white;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .order-status {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .status-pending { background: #fef5e7; color: #f39c12; }
    .status-processing { background: #e3f2fd; color: #2196f3; }
    .status-shipped { background: #f3e5f5; color: #9c27b0; }
    .status-delivered { background: #e8f5e9; color: #4caf50; }
    .status-cancelled { background: #ffebee; color: #f44336; }
    
    .info-section {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1.5rem 0;
    }
    
    .order-items {
        margin-top: 2rem;
    }
    
    .order-item {
        display: flex;
        gap: 1.5rem;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary" style="margin-bottom: 2rem;">
    ← Înapoi la comenzi
</a>

<div class="order-detail">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Comanda #<?php echo e($order->id); ?></h1>
            <p style="color: #718096;">Plasată la <?php echo e($order->created_at->format('d M Y, H:i')); ?></p>
        </div>
        <div class="order-status status-<?php echo e($order->status); ?>">
            <?php echo e(ucfirst($order->status)); ?>

        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        <div class="info-section">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2d3748;">Informații Client</h3>
            <p style="margin-bottom: 0.5rem;"><strong>Nume:</strong> <?php echo e($order->user->name); ?></p>
            <p><strong>Email:</strong> <?php echo e($order->user->email); ?></p>
        </div>
        
        <div class="info-section">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2d3748;">Adresă de Livrare</h3>
            <p style="line-height: 1.6;"><?php echo e($order->shipping_address); ?></p>
        </div>
        
        <div class="info-section">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2d3748;">Sumar Comandă</h3>
            <p style="margin-bottom: 0.5rem;"><strong>Subtotal:</strong> <?php echo e(number_format($order->total_price, 2)); ?> RON</p>
            <p style="margin-bottom: 0.5rem;"><strong>Livrare:</strong> <span style="color: #48bb78;">GRATUITĂ</span></p>
            <p style="font-size: 1.3rem; font-weight: bold; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #cbd5e0;">
                <strong>Total:</strong> <?php echo e(number_format($order->total_price, 2)); ?> RON
            </p>
        </div>
    </div>
    
    <div class="order-items">
        <h2 style="font-size: 1.8rem; margin-bottom: 1.5rem;">Produse Comandate</h2>
        
        <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="order-item">
            <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                <?php if($item->product->image_url): ?>
                    <img src="<?php echo e($item->product->image_url); ?>" alt="<?php echo e($item->product->name); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                <?php else: ?>
                    👟
                <?php endif; ?>
            </div>
            
            <div style="flex: 1;">
                <div style="color: #667eea; font-weight: 600; text-transform: uppercase; font-size: 0.9rem;">
                    <?php echo e($item->product->brand); ?>

                </div>
                <h3 style="font-size: 1.3rem; margin: 0.5rem 0;"><?php echo e($item->product->name); ?></h3>
                <p style="color: #718096;">
                    Mărime: <?php echo e($item->product->size); ?> | Culoare: <?php echo e($item->product->color); ?>

                </p>
                <p style="color: #4a5568; margin-top: 0.5rem;">
                    <?php echo e($item->quantity); ?> x <?php echo e(number_format($item->price, 2)); ?> RON
                </p>
            </div>
            
            <div style="text-align: right;">
                <p style="font-size: 1.5rem; font-weight: bold;">
                    <?php echo e(number_format($item->quantity * $item->price, 2)); ?> RON
                </p>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/orders/show.blade.php ENDPATH**/ ?>