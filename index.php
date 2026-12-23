<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: view/login/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Sistema de Ventas UniNorte</title>
  <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
  <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
  <link rel="stylesheet" href="public/css/bracket.css">
  <link rel="stylesheet" href="public/css/system-ui.css">
  <script>
    try { if (localStorage.getItem('uninorte-theme') === 'dark') document.documentElement.classList.add('theme-dark'); } catch (e) {}
  </script>
</head>
<body class="dashboard-page">
  <div class="br-logo"><a href="index.php"><span>[</span>Ventas<span>]</span></a></div>
  <div class="br-sideleft overflow-y-auto">
    <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
    <div class="br-sideleft-menu">
      <a href="index.php" class="br-menu-link active"><div class="br-menu-item"><i class="menu-item-icon icon ion-ios-home-outline tx-22"></i><span class="menu-item-label">Dashboard</span></div></a>
      <a href="#" class="br-menu-link show-sub"><div class="br-menu-item"><i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i><span class="menu-item-label">Mantenimiento</span><i class="menu-item-arrow fa fa-angle-down"></i></div></a>
      <ul class="br-menu-sub nav flex-column" style="display:block">
        <li class="nav-item"><a href="view/MntProducto/index.php" class="nav-link">Productos</a></li>
        <li class="nav-item"><a href="view/MntUsuario/index.php" class="nav-link">Usuarios</a></li>
      </ul>
    </div>
  </div>

  <div class="br-header">
    <div class="br-header-left pd-l-20"><strong class="tx-gray-800">Sistema de Ventas UniNorte</strong></div>
    <div class="br-header-right pd-r-20">
      <div class="d-flex align-items-center"><button type="button" class="theme-toggle mg-r-10" data-theme-toggle><i data-theme-icon class="icon ion-ios-moon-outline"></i><span data-theme-label>Modo oscuro</span></button><span class="tx-12 tx-gray-600 mg-r-10 hidden-xs-down"><?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario'); ?></span><a href="controller/logout.php" class="nav-link"><i class="icon ion-power mg-r-5"></i>Cerrar sesión</a></div>
    </div>
  </div>

  <div class="br-mainpanel">
    <div class="br-pageheader pd-y-15 pd-l-20"><nav class="breadcrumb pd-0 mg-0 tx-12"><span class="breadcrumb-item active">Dashboard</span></nav></div>
    <div class="br-pagebody">
      <div class="dashboard-hero pd-30 mg-b-30">
        <div class="row align-items-center">
          <div class="col-md-8">
            <p class="tx-11 tx-uppercase tx-medium mg-b-5 op-7">Panel principal</p>
            <h3 class="tx-white mg-b-8">Bienvenido al sistema de ventas</h3>
            <p class="mg-b-0 op-8">Consulta los indicadores generales y administra tus productos y usuarios.</p>
          </div>
          <div class="col-md-4 tx-right hidden-sm-down"><i class="icon ion-ios-pulse tx-white" style="font-size:72px;opacity:.25"></i></div>
        </div>
      </div>

      <div class="row row-sm mg-b-30">
        <div class="col-md-4 mg-b-20">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start"><div><p class="tx-11 tx-uppercase tx-medium tx-gray-600 mg-b-8">Productos activos</p><h2 class="mg-b-5">--</h2><span class="badge badge-soft-success">Disponibles</span></div><div class="stat-icon"><i class="icon ion-checkmark-circled"></i></div></div>
          </div>
        </div>
        <div class="col-md-4 mg-b-20">
          <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-start"><div><p class="tx-11 tx-uppercase tx-medium tx-gray-600 mg-b-8">Productos inactivos</p><h2 class="mg-b-5">--</h2><span class="badge" style="background:#ffedd5;color:#c2410c">Sin disponibilidad</span></div><div class="stat-icon"><i class="icon ion-ios-minus-outline"></i></div></div>
          </div>
        </div>
        <div class="col-md-4 mg-b-20">
          <div class="stat-card danger">
            <div class="d-flex justify-content-between align-items-start"><div><p class="tx-11 tx-uppercase tx-medium tx-gray-600 mg-b-8">Total registrados</p><h2 class="mg-b-5">--</h2><span class="badge" style="background:#fee2e2;color:#b91c1c">Inventario</span></div><div class="stat-icon"><i class="icon ion-cube"></i></div></div>
          </div>
        </div>
      </div>

      <div class="row row-sm">
        <div class="col-lg-8 mg-b-20">
          <div class="activity-card pd-20">
            <div class="d-flex justify-content-between align-items-center mg-b-20"><h6 class="tx-uppercase tx-bold tx-13 mg-b-0">Accesos rápidos</h6><span class="tx-11 tx-gray-500">Gestión del sistema</span></div>
            <div class="row row-sm">
              <div class="col-sm-6 mg-b-10"><a href="view/MntProducto/index.php" class="btn btn-outline-primary btn-block pd-y-15"><i class="fa fa-cube mg-r-8"></i>Administrar productos</a></div>
              <div class="col-sm-6 mg-b-10"><a href="view/MntUsuario/index.php" class="btn btn-outline-primary btn-block pd-y-15"><i class="fa fa-users mg-r-8"></i>Administrar usuarios</a></div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mg-b-20">
          <div class="activity-card pd-20"><h6 class="tx-uppercase tx-bold tx-13 mg-b-15">Estado del sistema</h6><p class="mg-b-8"><span class="square-8 bg-success rounded-circle mg-r-8"></span><strong>Servicios activos</strong></p><p class="tx-12 tx-gray-600 mg-b-0">Interfaz disponible para administración.</p></div>
        </div>
      </div>
    </div>
  </div>
  <script src="public/lib/jquery/jquery.js"></script>
  <script src="public/lib/popper.js/popper.js"></script>
  <script src="public/lib/bootstrap/bootstrap.js"></script>
  <script src="public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
  <script src="public/js/bracket.js"></script>
  <script src="public/js/theme-toggle.js"></script>
</body>
</html>