<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FerroMax - Iniciar sesión</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(-45deg, #1f2937, #f97316, #ea580c, #374151);
            background-size: 400% 400%;
            animation: fondo 12s ease infinite;
        }
        @keyframes fondo { 0%{background-position:0 50%} 50%{background-position:100% 50%} 100%{background-position:0 50%} }
        @keyframes entrar { from {opacity:0; transform: translateY(30px)} to {opacity:1; transform:none} }
        @keyframes sacudir { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-10px)} 40%,80%{transform:translateX(10px)} }

        .tarjeta {
            width: 100%; max-width: 380px; background: #fff; border-radius: 14px; padding: 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,.3); animation: entrar .7s ease;
        }
        .tarjeta.error { animation: sacudir .5s; }
        .logo { text-align: center; color: #ea580c; }
        .logo i { font-size: 56px; display: inline-block; transition: transform .4s; }
        .logo i:hover { transform: rotate(360deg) scale(1.1); }
        h1 { text-align: center; font-size: 26px; margin: 8px 0 4px; color: #1f2937; }
        .sub { text-align: center; color: #6b7280; font-size: 14px; margin-bottom: 22px; }

        .campo { position: relative; margin-bottom: 16px; }
        .campo i.icono { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; transition: color .3s; }
        .campo input {
            width: 100%; padding: 12px 40px; border: 2px solid #e5e7eb; border-radius: 8px;
            font-size: 15px; outline: none; transition: border-color .3s, box-shadow .3s;
        }
        .campo input:focus { border-color: #f97316; box-shadow: 0 0 0 4px rgba(249,115,22,.15); }
        .campo input:focus ~ i.icono { color: #f97316; }
        .ojo { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #9ca3af; }
        .ojo:hover { color: #f97316; }

        .recordar { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #4b5563; margin-bottom: 18px; }
        button.entrar {
            width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #f97316; color: #fff;
            font-size: 16px; cursor: pointer; transition: transform .2s, background .3s, box-shadow .3s;
        }
        button.entrar:hover { background: #ea580c; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(249,115,22,.4); }

        .msg { padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; display: flex; gap: 8px; align-items: center; animation: entrar .4s; }
        .msg.error { background: #fee2e2; color: #991b1b; }
        .msg.ok { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="tarjeta {{ ($errors->any() || session('error')) ? 'error' : '' }}">
        <div class="logo"><i class="bi bi-tools"></i></div>
        <h1>FerroMax</h1>
        <p class="sub">Sistema de facturación e inventario para ferreterías</p>

        @if(session('ok'))
            <div class="msg ok"><i class="bi bi-check-circle-fill"></i> {{ session('ok') }}</div>
        @endif
        @if(session('error'))
            <div class="msg error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
        @endif
        @foreach($errors->all() as $e)
            <div class="msg error"><i class="bi bi-x-circle-fill"></i> {{ $e }}</div>
        @endforeach

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="campo">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico" autofocus>
                <i class="bi bi-envelope-fill icono"></i>
            </div>
            <div class="campo">
                <input type="password" name="password" id="password" placeholder="Contraseña">
                <i class="bi bi-lock-fill icono"></i>
                <i class="bi bi-eye-fill ojo" id="ojo"></i>
            </div>
            <label class="recordar"><input type="checkbox" name="recordar"> Recordarme</label>
            <button class="entrar" type="submit"><i class="bi bi-box-arrow-in-right"></i> Ingresar</button>
        </form>
    </div>

    <script>
        document.getElementById('ojo').addEventListener('click', function () {
            const p = document.getElementById('password');
            const ver = p.type === 'password';
            p.type = ver ? 'text' : 'password';
            this.className = 'bi ' + (ver ? 'bi-eye-slash-fill' : 'bi-eye-fill') + ' ojo';
        });
    </script>
</body>
</html>
