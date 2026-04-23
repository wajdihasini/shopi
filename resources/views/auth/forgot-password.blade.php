<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — ShopLaravel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f172a,#1e1b4b)}
        .card{background:white;border-radius:24px;padding:2.5rem;width:100%;max-width:440px;box-shadow:0 25px 80px rgba(0,0,0,0.3)}
        .brand{font-size:1.25rem;font-weight:900;background:linear-gradient(135deg,#6366f1,#a855f7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:1.75rem;display:block;text-decoration:none}
        .icon-circle{width:60px;height:60px;background:rgba(99,102,241,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#6366f1;margin-bottom:1.25rem}
        h1{font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:0.5rem}
        p{color:#64748b;font-size:0.9rem;line-height:1.6;margin-bottom:1.5rem}
        .form-group{margin-bottom:1rem}
        label{display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.375rem}
        input{width:100%;padding:0.75rem 1rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;font-size:0.9375rem;font-family:inherit;outline:none;transition:all .2s}
        input:focus{background:white;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15)}
        .btn{width:100%;padding:0.875rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;border:none;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;font-family:inherit;box-shadow:0 4px 15px rgba(99,102,241,.35);transition:all .2s}
        .btn:hover{transform:translateY(-1px)}
        .back{display:flex;align-items:center;gap:.5rem;color:#6366f1;text-decoration:none;font-size:.875rem;font-weight:600;margin-top:1.25rem;justify-content:center}
        .alert{padding:.75rem 1rem;border-radius:10px;font-size:.875rem;margin-bottom:1rem;background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
        .invalid{color:#ef4444;font-size:.8rem;margin-top:.25rem}
    </style>
</head>
<body>
    <div class="card">
        <a href="{{ route('home') }}" class="brand"><i class="fa-solid fa-bolt"></i> ShopLaravel</a>
        <div class="icon-circle"><i class="fa-solid fa-key"></i></div>
        <h1>Mot de passe oublié ?</h1>
        <p>Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>

        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="vous@example.com" required autofocus>
                @error('email') <div class="invalid">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn"><i class="fa-solid fa-paper-plane"></i> Envoyer le lien</button>
        </form>

        <a href="{{ route('login') }}" class="back">
            <i class="fa-solid fa-arrow-left"></i> Retour à la connexion
        </a>
    </div>
</body>
</html>
