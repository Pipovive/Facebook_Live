<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Facebook – inicia sesión o regístrate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
      font-family: Helvetica, Arial, sans-serif;
    }
    .facebook-logo {
      color: #1877f2;
      font-size: 58px;
      font-weight: 700;
      letter-spacing: -1px;
    }
    .login-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px;
      width: 360px;
    }
    .btn-facebook {
      background-color: #1877f2;
      color: white;
      font-weight: 600;
    }
    .btn-facebook:hover {
      background-color: #166fe5;
    }
    .link {
      color: #1877f2;
      text-decoration: none;
      font-size: 14px;
    }
    .link:hover { text-decoration: underline; }
    .divider {
      border-bottom: 1px solid #dadde1;
      margin: 20px 0;
    }
  </style>
</head>
<body>

  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-center vh-100 gap-5">

    <!-- Lado Izquierdo -->
    <div class="text-center text-md-start">
      <h1 class="facebook-logo">facebook</h1>
      <h4 style="max-width: 400px;">
        Facebook te ayuda a comunicarte y compartir con las personas que forman parte de tu vida.
      </h4>
    </div>

    <!-- Tarjeta de inicio de sesión -->
    <div class="login-card">
      <form action="{{route('login')}}" method="POST">
        @csrf
        <div class="mb-3" for="email" :value="__('Email')" >
          <input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" class="form-control form-control-lg" placeholder="Correo electrónico o número de teléfono">
        </div>
        <div class="mb-3" for="password" :value="__('Password')">
          <input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"  class="form-control form-control-lg" placeholder="Contraseña">
        </div>
        <button type="submit" class="btn btn-facebook w-100 btn-lg mb-2">Iniciar sesión</button>
        <div class="text-center mb-3">
          <a href="#" class="link">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="divider"></div>
        <div class="text-center">
          <a href="{{route('register')}}" class="btn btn-success btn-lg fw-bold">Crear cuenta nueva</a>
        </div>
      </form>
    </div>

  </div>

  <p class="text-center mt-4 text-muted" style="font-size: 13px;">
    © 2025 Facebook Clone — Solo vista con fines educativos.
  </p>

</body>
</html>
