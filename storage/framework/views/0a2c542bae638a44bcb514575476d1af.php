<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .auth-container {
        max-width: 450px;
        margin: 4rem auto;
        background: white;
        padding: 3rem;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .auth-container .form-group {
        display: block;
        margin-bottom: 1.5rem;
    }
    
    .auth-container .form-group > label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #2d3748;
    }
    
    .auth-container .form-group > input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 5px;
        font-size: 1rem;
    }
    
    .auth-container .form-group > input:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .auth-container .form-group--remember {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .auth-container .form-check {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin: 0;
    }

    .auth-container .form-check input[type="checkbox"] {
        width: auto;
        margin: 0;
        flex-shrink: 0;
    }

    .auth-container .form-check label {
        margin: 0;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .error-message {
        color: #e53e3e;
        font-size: 0.9rem;
        margin-top: 0.25rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-container">
    <h1 style="text-align: center; font-size: 2rem; margin-bottom: 2rem; color: #667eea;">
        👟 Login
    </h1>
    
    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>
        
        <div class="form-group">
            <label for="email">Adresă Email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="email">
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="error-message"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div class="form-group">
            <label for="password">Parolă</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="error-message"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div class="form-group form-group--remember">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                <label for="remember">Reține-mă</label>
            </div>
        </div>
        
        <button type="submit" class="btn" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-bottom: 1rem;">
            Autentifică-te
        </button>
        
        <div style="text-align: center;">
            <p style="color: #718096;">
                Nu ai cont? 
                <a href="<?php echo e(route('register')); ?>" style="color: #667eea; text-decoration: none; font-weight: 600;">
                    Înregistrează-te
                </a>
            </p>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jilav\sneakers_laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>