<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="description" content="Tienda Virtual">
    <!-- Twitter meta-->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:site" content="@pratikborsadiya">
    <meta property="twitter:creator" content="@pratikborsadiya">
    <!-- Open Graph Meta-->
	<?php 
		$nombreSitio = NOMBRE_EMPRESA;
		// ! AGREGAR AQUI EL CAMPO DE $descripcionCorta
		$descripcion = DESCRIPCION;
		$nombrePagina = NOMBRE_EMPRESA;
		$urlWeb = base_url();
		$urlImg = media()."/images/logo560x292.png";
		if(!empty($data['page_title'])){
			// ! CAMBIAR AQUI EL VALOR DE LA DESCRIPCION
			$descripcion = $data['page_name'];
			// $descripcion = DESCRIPCION;
			$nombrePagina = $data['page_title'];
		}
	?>
	<meta property="og:locale" content='es_ES'/>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?=$nombreSitio?>">
    <meta property="og:description" content="<?=$descripcion?>">
    <meta property="og:title" content="<?=$nombrePagina?>">
    <meta property="og:url" content="<?=$urlWeb?>">
    <meta property="og:image" content="<?=$urlImg?>">
    <title><?= $data['page_tag']; ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="FranciscoMeza">
    <!-- Color del template -->
    <meta name="theme-color" content="#009688">
    <!-- Main CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/main.css">
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/bootstrap-select.min.css">
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/js/datepicker/jquery-ui.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&family=Lato&family=Montserrat&family=Nunito&family=Poppins&family=Quicksand&family=Raleway&family=Rubik&display=swap" rel="stylesheet">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/style.css">
    <link rel="shortcut icon" href="<?= media(); ?>images/logo.png">  
  </head>
  <body class="app sidebar-mini">
    <div id="divLoading">
      <div>
        <img src="<?= media(); ?>/images/loading.svg" alt="Loading">
      </div>
    </div>
    <!-- Navbar-->
    <header class="app-header"><a class="app-header__logo" href="<?= base_url(); ?>/dashboard"><img src="<?= media() ?>images/lg.jpeg" alt=""></a>
      <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
      <!-- Navbar Right Menu-->
      <ul class="app-nav">
        <!-- User Menu-->
        <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
          <ul class="dropdown-menu settings-menu dropdown-menu-right">
            <li><a class="dropdown-item" href="<?= base_url(); ?>/opciones"><i class="fa fa-cog fa-lg"></i> Settings</a></li>
            <li><a class="dropdown-item" href="<?= base_url(); ?>/usuarios/perfil"><i class="fa fa-user fa-lg"></i> Perfil</a></li>
            <li><a class="dropdown-item" href="<?= base_url(); ?>/logout"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </header>
    <?php require_once("nav_admin.php"); ?>