<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Turismo El Salvador')</title>
    <style>
        :root{--azul:#0b3d91;--celeste:#e8f0fe;--texto:#1f2937;--gris:#6b7280;--borde:#e5e7eb}
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,Segoe UI,Roboto,sans-serif;color:var(--texto);background:#f9fafb}
        header{background:var(--azul);color:#fff}
        .wrap{max-width:1100px;margin:0 auto;padding:0 20px}
        nav{display:flex;justify-content:space-between;align-items:center;padding:16px 0}
        nav a{color:#fff;text-decoration:none;margin-left:20px}
        nav .logo{font-weight:700;font-size:1.2rem;margin:0}
        main{padding:30px 20px 60px}
        h1{margin-top:0}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px}
        .card{background:#fff;border:1px solid var(--borde);border-radius:12px;overflow:hidden;display:flex;flex-direction:column}
        .card .img{background:var(--celeste);font-size:3.5rem;text-align:center;padding:24px}
        .card .body{padding:16px;display:flex;flex-direction:column;gap:8px;flex:1}
        .badge{display:inline-block;background:var(--celeste);color:var(--azul);font-size:.78rem;padding:3px 10px;border-radius:999px}
        .btn{display:inline-block;background:var(--azul);color:#fff;border:0;padding:10px 18px;border-radius:8px;text-decoration:none;cursor:pointer;font-size:1rem}
        .btn.sec{background:#fff;color:var(--azul);border:1px solid var(--azul)}
        .filtros{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px}
        input,select,textarea{padding:10px;border:1px solid var(--borde);border-radius:8px;font:inherit;width:100%}
        .filtros input,.filtros select{width:auto;flex:1;min-width:150px}
        .panel{background:#fff;border:1px solid var(--borde);border-radius:12px;padding:24px}
        table{width:100%;border-collapse:collapse}
        td,th{padding:10px;border-bottom:1px solid var(--borde);text-align:left}
        .ok{background:#dcfce7;border:1px solid #86efac;padding:12px;border-radius:8px;margin-bottom:16px}
        .error{color:#b91c1c;font-size:.85rem}
        label{display:block;margin:14px 0 6px;font-weight:600}
        .muted{color:var(--gris)}
        footer{text-align:center;color:var(--gris);padding:20px;border-top:1px solid var(--borde)}
        .detalle{display:grid;grid-template-columns:2fr 1fr;gap:24px}
        @media(max-width:760px){.detalle{grid-template-columns:1fr}}
    </style>
</head>
<body>
<header>
    <div class="wrap">
        <nav>
            <a class="logo" href="{{ route('lugares.index') }}">🇸🇻 Turismo El Salvador</a>
            <div>
                <a href="{{ route('lugares.index') }}">Destinos</a>
                <a href="{{ route('contacto.create') }}">Contacto</a>
            </div>
        </nav>
    </div>
</header>
<main class="wrap">
    @yield('contenido')
</main>
<footer>Catálogo turístico · Proyecto académico MVC con Laravel</footer>
</body>
</html>
