<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <!--Borramos el Cache del navegador-->
  <meta http-equiv='cache-control' content='no-cache'>
  <meta http-equiv='expires' content='0'>
  <meta http-equiv='pragma' content='no-cache'>
  <!--Titulo del Navegador-->
  <title>Dashboard</title>
  <!-- Bootstrap core CSS -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/bootstrap5/css/app.min.css">
  <!-- Custom styles for this template -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/css/Principal/estiloprincipal.css">
  <link rel="shortcut icon" href="<?php echo base_url() ?>/img/logo.png">  
  <!--Fontawesome link para iconos personalizados-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/js/kitfontawesome.js">
  <script src="<?php echo base_url(); ?>/js/sweetalert2@10.js"></script>
  <script src="<?php echo base_url(); ?>/js/8662f38f37.js"></script>
</head>
<body>
   <div class="loader"></div>
    <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <!-- navegador principal -->
      <nav  class="navbar navbar-expand-lg main-navbar sticky ">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li>
              <a href="#" data-toggle="sidebar" class="nav-link nav-link-lgcollapse-btn"> 
                <i data-feather="menu"></i>
              </a>
		        </li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" class="img_perfil" src="<?php echo base_url('img/usuarios/'.session('imagen').'')?>"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
             <center>
                <div class="dropdown-title">
                  Bienvenid@
                  <br> 
                  <!-- imprime el nombre del usuario que inicio sesion -->
                  <?php echo session('nombres')." ".session('apellidos')  ?>
                  
                  </div>
              <a href="<?php echo base_url('index.php/Perfil') ?>" class="dropdown-item has-icon"> <i class="far
                  fa-user"></i> Perfil</a>
              <div class="dropdown-divider"></div>
              <a href="<?php echo base_url('index.php/Login/cerrarSesion'); ?>" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesion
              </a> 
             </center>
            </div>
          </li>
        </ul>
      </nav>
      <!-- Fin navegador principal -->
      <!-- Menu Lateral-->
     <div class="main-sidebar">
        <aside id="sidebar-wrapper" >
          <div class="sidebar-brand">
            
          </div>
          <div class="sidebar-user">
           <div class="sidebar-user-picture">
              <img alt="image" src="<?php echo base_url('img/usuarios/'.session('imagen').'')?>">
            </div>
            <br>
            <div class="sidebar-user-details">
             <div class="user-name">
                 <!-- imprime el nombre del usuario que inicio sesion -->
                 <?php echo session('nombres'). " " .session('apellidos') ; ?>
                 
             </div>
             <div class="user-role">
                 <!-- imprime el nombre del Tipo usuario que inicio sesion -->
                 <?php echo session('tipo')  ?>
            </div>
            </div>
          </div>
          
          <ul class="sidebar-menu">
            <li class="menu-header">Menu</li>

            <li class="dropdown">
              <a href="<?php echo base_url('index.php/InicioAdmin') ?>" class="nav-link"><i data-feather="airplay" class="icono_menu"></i><span>Panel de Control</span></a>
            </li>
            <!-- Validamos los permisos para acceder a esta opción -->
            <?php
              if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario")||(session('tipo')=="usuario"))
              {
            ?>
            <hr>
              <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="file-plus" class="icono_menu"></i><span>Crear</span></a>
                <ul class="dropdown-menu">
                  <!-- Validamos los permisos para acceder a esta opción -->
                  <?php
                    if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario"))
                    {
                  ?>
                      <li><a href="<?php echo base_url('index.php/Usuarios') ?>" class="nav-link"><i data-feather="users" class="icono_menu"></i><span>Usuarios</span></a></li>
                  <?php
                    }
                    if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario")||(session('tipo')=="Usuario"))
                    {
                  ?>
                    <li><a href="<?php echo base_url('index.php/Conductores') ?>" class="nav-link"><i data-feather="user-plus" class="icono_menu"></i><span>Conductores</span></a></li>
                    <li><a href="<?php echo base_url('index.php/Vehiculos') ?>" class="nav-link"><i data-feather="truck" class="icono_menu"></i><span>Vehiculos</span></a></li> 
                    <!--<li><a href="#" class="nav-link menu-toggle nav-link has-dropdown"><i data-feather="truck" class="icono_menu"></i><span>Vehiculos</span></a></li> -->
                  <?php
                    }
                  ?>
                </ul>
              </li>
            </hr>
            
            <hr>
              <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="plus-square" class="icono_menu"></i><span>Ingresar</span></a>
                <ul class="dropdown-menu">
                  <!-- Validamos los permisos para acceder a esta opción -->
                  <?php
                    if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario")||(session('tipo')=="Usuario"))
                    {
                  ?>
                      <li><a href="<?php echo base_url('index.php/Combustible') ?>" class="nav-link"><i data-feather="droplet" class="icono_menu"></i><span>Combustible</span></a></li>
                      <li><a href="<?php echo base_url('index.php/Mantenimientos') ?>" class="nav-link"><i data-feather="settings" class="icono_menu"></i><span>Mantenimientos</span></a></li>
                  <?php
                    }
                  ?>
                </ul>
              </li>
            </hr>

            <hr>
              <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="check-square" class="icono_menu"></i><span>Asignar</span></a>
                <ul class="dropdown-menu">
                  <!-- Validamos los permisos para acceder a esta opción -->
                  <?php
                    if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario")||(session('tipo')=="Usuario"))
                    {
                  ?>
                      <li><a href="<?php echo base_url('index.php/Cconductor') ?>" class="nav-link"><i data-feather="user-check" class="icono_menu"></i><span>Conductores a un Vehiculo</span></a></li>
                      
                  <?php
                    }
                  ?>
                </ul>
              </li>
            </hr>

            <hr>
              <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="file-text" class="icono_menu"></i><span>Reportes</span></a>
                <ul class="dropdown-menu">
                  <!-- Validamos los permisos para acceder a esta opción -->
                  <?php
                    if( (session('tipo')=="Administrador")||(session('tipo')=="Superusuario")||(session('tipo')=="Usuario"))
                    {
                  ?>
                  
                      <li><a href="<?php echo base_url('index.php/RConductores') ?>" class="nav-link"><i data-feather="users" class="icono_menu"></i><span>Conductores</span></a></li>
                      <li><a href="<?php echo base_url('index.php/RVehiculos') ?>" class="nav-link"><i data-feather="truck" class="icono_menu"></i><span>Vehiculos</span></a></li>
                      <hr>
                      <li><a href="<?php echo base_url('index.php/RCombustibles') ?>" class="nav-link"><i data-feather="droplet" class="icono_menu"></i><span>Combustible</span></a></li>
                      <li><a href="<?php echo base_url('index.php/RMantenimientos') ?>" class="nav-link"><i data-feather="settings" class="icono_menu"></i><span>Mantenimientos</span></a></li>
                      <hr>
                      <li><a href="<?php echo base_url('index.php/RAsignaciones') ?>" class="nav-link"><i data-feather="user-check" class="icono_menu"></i><span>Asignaciones</span></a></li>
                  <?php
                    }
                  ?>
                </ul>
              </li>
            </hr>
            <?php
              }
            ?>

            <hr></hr>
              
              
              <!-- Validamos los permisos para acceder a esta opción -->
              
            
            
          </ul>
          
        </aside>
      </div>
      <!-- Menu Lateral-->
      
      <!-- Conenido Principal -->
      
      <!-- Fin Conenido Principal -->
      
      
    </div>
  </div>
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="<?php echo base_url(); ?>/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap core JavaScript -->
  <script src="<?php echo base_url(); ?>/js/app.min.js"></script>
  <script src="<?php echo base_url(); ?>/js/scripts.js"></script>
  <script src="<?php echo base_url(); ?>/js/moments.js"></script>

</body>

</html>

