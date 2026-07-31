<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo ?? 'EventDesk - Plataforma de Eventos' }}</title>



    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background-color: #0f172a; color: #f8fafc; margin: 0; padding: 0; }
        header { background-color: #1e293b; border-bottom: 1px solid #334155; padding: 20px 0; }
        .nav-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: #38bdf8; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .main-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .btn-primary { background-color: #0284c7; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
        .btn-primary:hover { background-color: #0369a1; }
    </style>
</head>
<body>

<header>
    <div class="nav-container">
        <a href="/" class="logo">
            🎟️ EventDesk
        </a>
        <nav>
            <a href="/eventos/criar" class="btn-primary">+ Criar Evento</a>
        </nav>
    </div>
</header>

<main class="main-container">
    {{ $slot }}
</main>

@stack('scripts')
</body>
</html>
