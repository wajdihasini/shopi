<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifier votre email — ShopLaravel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f172a,#1e1b4b)}
        .card{background:white;border-radius:24px;padding:2.5rem;width:100%;max-width:480px;box-shadow:0 25px 80px rgba(0,0,0,0.3);text-align:center}
        .brand{font-size:1.25rem;font-weight:900;background:linear-gradient(135deg,#6366f1,#a855f7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:1.75rem;display:block;text-decoration:none}
        .icon-circle{width:80px;height:80px;background:rgba(99,102,241,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#6366f1;margin:0 auto 1.5rem}
        h1{font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:0.875rem}
        p{color:#64748b;font-size:0.9375rem;line-height:1.7;margin-bottom:1.5rem}
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.75rem 1.75rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;border:none;border-radius:12px;font-size:.9375rem;font-weight:700;cursor:pointer;font-family:inherit;text-decoration:none}
        .alert{padding:.75rem 1rem;border-radius:10px;font-size:.875rem;margin-bottom:1.25rem;background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
        .logout-link{display:inline-flex;align-items:center;gap:.5rem;color:#94a3b8;font-size:.875rem;text-decoration:none;margin-top:1rem}
        .logout-link:hover{color:#64748b}
    </style>
</head>
<body>
    <div class="card">
        <a href="{{ route('home') }}" class="brand"><i class="fa-solid fa-bolt"></i> ShopLaravel</a>
        <div class="icon-circle"><i class="fa-regular fa-envelope"></i></div>
        <h1>Vérifiez votre email</h1>
        <p>Merci pour votre inscription ! Avant de continuer, veuillez vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer.</p>

        @if(session('status') == 'verification-link-sent')
            <div class="alert">
                <i class="fa-solid fa-circle-check"></i>
                Un nouveau lien de vérification a été envoyé à votre adresse email.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn">
                <i class="fa-solid fa-paper-plane"></i> Renvoyer l'email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-link" style="background:none;border:none;cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Se déconnecter
            </button>
        </form>
    </div>
</body>
</html>
