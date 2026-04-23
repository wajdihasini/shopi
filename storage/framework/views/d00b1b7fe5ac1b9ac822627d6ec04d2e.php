<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Shopi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh; background: #0F172A;
            display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background: radial-gradient(ellipse 70% 60% at 15% 15%, rgba(255,45,32,0.08) 0%, transparent 55%);
            pointer-events: none;
        }
        .card {
            position: relative; z-index: 1;
            background: rgba(30,41,59,0.95);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; padding: 2.5rem 2rem;
            width: 100%; max-width: 440px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }
        .brand { display:flex;align-items:center;gap:.625rem;margin-bottom:2rem;text-decoration:none; }
        .brand-icon { width:36px;height:36px;background:#FF2D20;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;color:white;box-shadow:0 4px 12px rgba(255,45,32,0.4); }
        .brand-name { font-size:1.5rem;font-weight:900;color:white;letter-spacing:-.5px; }
        .brand-name span { color:#FF2D20; }
        h2 { font-size:1.5rem;font-weight:800;color:white;margin:0 0 .375rem;letter-spacing:-.5px; }
        .sub { color:rgba(255,255,255,.45);font-size:.9rem;margin:0 0 1.75rem; }
        .form-group { margin-bottom:1rem; }
        .two-col { display:grid;grid-template-columns:1fr 1fr;gap:1rem; }
        label { display:block;font-size:.875rem;font-weight:700;color:rgba(255,255,255,.75);margin-bottom:.375rem; }
        .inp-wrap { position:relative; }
        .inp-icon { position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3);font-size:.875rem; }
        input[type="text"], input[type="email"], input[type="password"] {
            width:100%;padding:.75rem 1rem .75rem 2.75rem;
            background:rgba(255,255,255,.07);border:1.5px solid rgba(255,255,255,.1);
            border-radius:12px;font-size:.9rem;font-family:inherit;color:white;outline:none;transition:border-color .2s;
        }
        input::placeholder { color:rgba(255,255,255,.25); }
        input:focus { background:rgba(255,255,255,.1);border-color:#FF2D20;box-shadow:0 0 0 3px rgba(255,45,32,.15); }
        .invalid { color:#FF6B63;font-size:.8rem;margin-top:.25rem; }
        .terms { display:flex;align-items:flex-start;gap:.625rem;font-size:.875rem;color:rgba(255,255,255,.5);cursor:pointer;margin-bottom:1.25rem; }
        .terms a { color:#FF2D20;text-decoration:none;font-weight:600; }
        .btn-submit { width:100%;padding:.875rem;background:#FF2D20;color:white;border:none;border-radius:12px;font-size:1rem;font-weight:800;cursor:pointer;font-family:inherit;box-shadow:0 4px 15px rgba(255,45,32,.4);transition:background .2s; }
        .btn-submit:hover { background:#CC1F14; }
        .footer-text { text-align:center;margin-top:1.5rem;font-size:.9rem;color:rgba(255,255,255,.4); }
        .footer-text a { color:#FF2D20;font-weight:700;text-decoration:none; }
        @media(max-width:480px) { .two-col { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="card">
        <a href="<?php echo e(route('home')); ?>" class="brand">
            <div class="brand-icon"><i class="fa-solid fa-bolt"></i></div>
            <span class="brand-name">Sho<span>pi</span></span>
        </a>
        <h2>Créer un compte ✨</h2>
        <p class="sub">Rejoignez la communauté Shopi</p>
        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>Nom complet</label>
                <div class="inp-wrap">
                    <i class="fa-regular fa-user inp-icon"></i>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Ahmed Ben Ali" required autofocus>
                </div>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group">
                <label>Email</label>
                <div class="inp-wrap">
                    <i class="fa-regular fa-envelope inp-icon"></i>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="vous@example.com" required>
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
            <div class="two-col">
                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-lock inp-icon"></i>
                        <input type="password" name="password" placeholder="Min. 8 car." required>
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
                <div class="form-group">
                    <label>Confirmer</label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-lock inp-icon"></i>
                        <input type="password" name="password_confirmation" placeholder="Répéter" required>
                    </div>
                </div>
            </div>
            <label class="terms">
                <input type="checkbox" required style="padding:0;width:auto;margin-top:2px;accent-color:#FF2D20;">
                <span>J'accepte les <a href="#">conditions d'utilisation</a></span>
            </label>
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-user-plus"></i> Créer mon compte
            </button>
        </form>
        <p class="footer-text">Déjà inscrit ? <a href="<?php echo e(route('login')); ?>">Se connecter</a></p>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/auth/register.blade.php ENDPATH**/ ?>