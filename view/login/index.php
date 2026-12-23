<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Twitter -->
    <meta name="twitter:site" content="@themepixels">
    <meta name="twitter:creator" content="@themepixels">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Bracket">
    <meta name="twitter:description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="twitter:image" content="http://themepixels.me/bracket/img/bracket-social.png">

    <!-- Facebook -->
    <meta property="og:url" content="http://themepixels.me/bracket">
    <meta property="og:title" content="Bracket">
    <meta property="og:description" content="Premium Quality and Responsive UI for Dashboard.">

    <meta property="og:image" content="http://themepixels.me/bracket/img/bracket-social.png">
    <meta property="og:image:secure_url" content="http://themepixels.me/bracket/img/bracket-social.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="600">

    <!-- Meta -->
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">

    <title>Acceso | Sistema de Ventas UniNorte</title>

    <!-- vendor css -->
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="../../public/css/bracket.css">
    <link rel="stylesheet" href="../../public/css/system-ui.css">
  </head>

  <body class="login-page">

    <div class="d-flex align-items-center justify-content-center ht-100v login-page">

      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> UniNorte <span class="tx-normal">]</span></div>
        <div class="tx-center tx-gray-600 mg-b-40">Sistema de Ventas</div>

        <div class="auth-tabs mg-b-25">
          <button type="button" class="auth-tab active" data-auth-tab="login">Iniciar sesión</button>
          <button type="button" class="auth-tab" data-auth-tab="registro">Crear usuario</button>
        </div>

        <div id="login-panel" class="auth-panel">
          <form action="../../controller/login.php" method="post">
            <div class="form-group">
              <input type="text" name="usuario" class="form-control" placeholder="Nombre de usuario" autocomplete="username" required>
            </div>
            <div class="form-group">
              <input type="password" name="clave" class="form-control" placeholder="Contraseña" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
          </form>

          <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger mg-t-20 tx-center">Credenciales inválidas o usuario inactivo.</div>
          <?php endif; ?>

          <div class="mg-t-40 tx-center tx-12 tx-gray-600">Acceso exclusivo para usuarios autorizados</div>
        </div>

        <div id="registro-panel" class="auth-panel" style="display:none">
          <form action="../../controller/registrar.php" method="post">
            <div class="form-group">
              <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>
            </div>
            <div class="form-group">
              <input type="text" name="usuario" class="form-control" placeholder="Nombre de usuario" autocomplete="username" required>
            </div>
            <div class="form-group">
              <input type="password" name="clave" class="form-control" placeholder="Contraseña (mínimo 6 caracteres)" autocomplete="new-password" required minlength="6">
            </div>
            <div class="form-group">
              <input type="password" name="confirmar" class="form-control" placeholder="Confirmar contraseña" autocomplete="new-password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Crear usuario</button>
          </form>

          <?php if (isset($_GET['registro'])):
            $mensajes = [
              'campos' => 'Complete todos los campos.',
              'clave' => 'Las contraseñas no coinciden.',
              'corta' => 'La contraseña debe tener al menos 6 caracteres.',
              'existente' => 'El nombre de usuario ya existe.',
              'error' => 'No se pudo crear el usuario.',
              'ok' => 'Usuario creado correctamente.'
            ];
            $tipo = $_GET['registro'];
            $clase = $tipo === 'ok' ? 'alert-success' : 'alert-danger';
          ?>
            <div class="alert <?php echo $clase; ?> mg-t-20 tx-center"><?php echo htmlspecialchars($mensajes[$tipo] ?? 'Operación no válida.'); ?></div>
          <?php endif; ?>
        </div>
      </div><!-- login-wrapper -->
    </div><!-- d-flex -->
    <button type="button" class="theme-toggle login-theme-toggle" data-theme-toggle><i data-theme-icon class="icon ion-ios-moon-outline"></i><span data-theme-label>Modo oscuro</span></button>

    <script>
      try { if (localStorage.getItem('uninorte-theme') === 'dark') document.documentElement.classList.add('theme-dark'); } catch (e) {}
    </script>
    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="../../public/js/theme-toggle.js"></script>
    <script>
      document.querySelectorAll('[data-auth-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('[data-auth-tab]').forEach(function (item) {
            item.classList.remove('active');
          });
          tab.classList.add('active');
          document.getElementById('login-panel').style.display = tab.dataset.authTab === 'login' ? 'block' : 'none';
          document.getElementById('registro-panel').style.display = tab.dataset.authTab === 'registro' ? 'block' : 'none';
        });
      });

      var tabInicial = new URLSearchParams(window.location.search).get('tab');
      if (tabInicial === 'registro') {
        var registroTab = document.querySelector('[data-auth-tab="registro"]');
        if (registroTab) registroTab.click();
      }
    </script>

  </body>
</html>
