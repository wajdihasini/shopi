<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Shopi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            background: #0F172A;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* Simple static background — no animations */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 60% at 15% 15%, rgba(255,45,32,0.08) 0%, transparent 55%),
                radial-gradient(ellipse 50% 50% at 85% 85%, rgba(255,45,32,0.05) 0%, transparent 55%);
            pointer-events: none;
        }

        .card {
            position: relative;
            z-index: 1;
            background: rgba(30,41,59,0.95);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-bottom: 2rem;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: #FF2D20;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: white;
            box-shadow: 0 4px 12px rgba(255,45,32,0.4);
        }

        .brand-name {
            font-size: 1.5rem;
            font-weight: 900;
            color: white;
            letter-spacing: -0.5px;
        }

        .brand-name span { color: #FF2D20; }

        h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            margin: 0 0 0.375rem;
            letter-spacing: -0.5px;
        }

        .sub {
            color: rgba(255,255,255,0.45);
            font-size: 0.9rem;
            margin: 0 0 1.75rem;
        }

        .form-group { margin-bottom: 1rem; }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 700;
            color: rgba(255,255,255,0.75);
            margin-bottom: 0.375rem;
        }

        .inp-wrap { position: relative; }

        .inp-icon {
            position: absolute;
            left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            font-size: 0.875rem;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: inherit;
            color: white;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        input::placeholder { color: rgba(255,255,255,0.25); }

        input:focus {
            background: rgba(255,255,255,0.1);
            border-color: #FF2D20;
            box-shadow: 0 0 0 3px rgba(255,45,32,0.15);
        }

        .invalid { color: #FF6B63; font-size: 0.8rem; margin-top: 0.25rem; }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.6);
            cursor: pointer;
        }

        .check-label input[type="checkbox"] {
            width: auto;
            padding: 0;
            accent-color: #FF2D20;
        }

        .forgot {
            color: #FF2D20;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            padding: 0.875rem;
            background: #FF2D20;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            font-family: inherit;
            box-shadow: 0 4px 15px rgba(255,45,32,0.4);
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit:hover { background: #CC1F14; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        .footer-text {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.4);
        }

        .footer-text a { color: #FF2D20; font-weight: 700; text-decoration: none; }

        .status-msg {
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: #34D399;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <a href="<?php echo e(route('home')); ?>" class="brand">
            <div class="brand-icon"><i class="fa-solid fa-bolt"></i></div>
            <span class="brand-name">Sho<span>pi</span></span>
        </a>

        <h2>Bon retour 👋</h2>
        <p class="sub">Connectez-vous à votre compte Shopi</p>

        <?php if(session('status')): ?>
            <div class="status-msg"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label>Email</label>
                <div class="inp-wrap">
                    <i class="fa-regular fa-envelope inp-icon"></i>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                           placeholder="vous@example.com" required autofocus
                           class="<?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>">
                </div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <div class="inp-wrap">
                    <i class="fa-solid fa-lock inp-icon"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="remember-row">
                <label class="check-label">
                    <input type="checkbox" name="remember"> Se souvenir
                </label>
                <?php if(Route::has('password.request')): ?>
                    <a href="<?php echo e(route('password.request')); ?>" class="forgot">Mot de passe oublié ?</a>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </button>
        </form>

        <p class="footer-text">
            Pas de compte ? <a href="<?php echo e(route('register')); ?>">Créer un compte</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/auth/login.blade.php ENDPATH**/ ?>