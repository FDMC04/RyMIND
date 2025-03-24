<?php
	$cantCarrito = 0;
	if(isset($_SESSION['arrCarrito']) and count($_SESSION['arrCarrito']) > 0)
	{
		foreach($_SESSION['arrCarrito'] as $product) {
			$cantCarrito += $product['cantidad'];
		}
	}
	$tituloPreguntas = !empty(getInfoPage(PPREGUNTAS)) ? getInfoPage(PPREGUNTAS)['titulo'] : "";
	$infoPreguntas = !empty(getInfoPage(PPREGUNTAS)) ? getInfoPage(PPREGUNTAS)['contenido'] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= $data['page_tag']; ?></title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<?php 
		$nombreSitio = NOMBRE_EMPRESA;
		// ! AGREGAR AQUI EL CAMPO DE $descripcionCorta
		$descripcion = DESCRIPCION;
		$nombreProducto = NOMBRE_EMPRESA;
		$urlWeb = base_url();
		$urlImg = media()."/images/logo560x292.png";
		if(!empty($data['producto'])){
			// ! CAMBIAR AQUI EL VALOR DE LA DESCRIPCION
			$descripcion = $data['producto']['desc_corta'];
			// $descripcion = DESCRIPCION;
			$nombreProducto = $data['producto']['nombre'];
			$urlWeb = base_url();
			$urlWeb = base_url()."/tienda/producto/".$data['producto']['idproducto']."/".$data['producto']['ruta'];
			$urlImg = $data['producto']['images'][0]['url_image'];
		}
	?>
	<meta property="og:locale" content='es_ES'/>
	<meta property="og:type" content='website'/>
	<meta property="og:site_name" content="<?=$nombreSitio?>"/>
	<meta property="og:description" content="<?=$descripcion?>"/>
	<meta property="og:title" content="<?=$nombreProducto?>"/>
	<meta property="og:url" content="<?=$urlWeb?>"/>
	<meta property="og:image" content="<?=$urlImg?>"/>
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="<?= media(); ?>images/logo.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/fonts/linearicons-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/MagnificPopup/magnific-popup.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/css/util.css">
	<link rel="stylesheet" type="text/css" href="<?=media()?>/tienda/css/main.css">
    <link rel="stylesheet" type="text/css" href="<?= media(); ?>/css/style.css">
<!--===============================================================================================-->
</head>
<body class="animsition">
<div class="modal fade" id="modalAyuda" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title"><?= $tituloPreguntas; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
			<div class="page-content">
				<?= $infoPreguntas; ?>
			</div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>
	<div id="divLoading">
      <div>
        <img src="<?= media(); ?>/images/loading.svg" alt="Loading">
      </div>
    </div>
	
	<!-- Header -->
	<header class="header-v3">
		<!-- Header desktop -->
		<div class="container-menu-desktop trans-03">
			<!-- <div class="top-bar">
				<div class="content-topbar flex-sb-m h-full container">
					<div class="left-top-bar">
						Free shipping for standard order over $100
					</div>

					<div class="right-top-bar flex-w h-full">
						<a href="#" class="flex-c-m trans-04 p-lr-25">
							Help &amp; FAQs
						</a>

						<a href="#" class="flex-c-m trans-04 p-lr-25">
							My Account
						</a>

						<a href="#" class="flex-c-m trans-04 p-lr-25">
							EN
						</a>

						<a href="#" class="flex-c-m trans-04 p-lr-25">
							USD
						</a>
					</div>
				</div>
			</div> -->
			<div class="wrap-menu-desktop">
				<nav class="limiter-menu-desktop p-l-45">
					
					<!-- Logo desktop -->		
					<a href="<?= base_url(); ?>" class="logo">
						<img src="<?= media(); ?>images/logo.png" alt="IMG-LOGO">
					</a>

					<!-- Menu desktop -->
					<div class="menu-desktop">
						<ul class="main-menu">
							<li>
								<a href="<?= base_url(); ?>">Inicio</a>
							</li>

							<li>
								<a href="<?= base_url(); ?>/tienda">Tienda</a>
							</li>

							<li>
								<a href="<?= base_url(); ?>/carrito">Carrito</a>
							</li>

							<li>
								<a href="<?= base_url(); ?>/nosotros">Nosotros</a>
							</li>

							<li>
								<a href="<?= base_url(); ?>/servicios">Servicios</a>
							</li>

							<li>
								<a href="<?= base_url(); ?>/contacto">Contacto</a>
							</li>
						</ul>
					</div>	

					<!-- Icon header -->
					<div class="wrap-icon-header flex-w flex-r-m m-r-15">
						<div class="icon-header-item cl3 hov-cli trans-04 p-lr-11 js-show-modal-search">
							<i class="zmdi zmdi-search"></i>
						</div>			
						<div class="flex-c-m h-full p-r-25 bor6">
						<?php if($data['page_name'] != "carrito" && $data['page_name'] != "procesarpago"){ ?>
							<div class="cantCarrito icon-header-item cl3 hov-cl1 trans-04 p-lr-11 icon-header-noti js-show-cart" data-notify="<?= $cantCarrito; ?>">
								<i class="zmdi zmdi-shopping-cart"></i>
								<!-- <i class="zmdi a-solid fa-cart-shopping"></i> -->
							</div>
							<?php }?>
						</div>
							
						<div class="flex-c-m h-full p-lr-19">
							<div class="icon-header-item cl3 hov-cl1 trans-04 p-lr-11 js-show-sidebar">
								<i class="zmdi zmdi-menu"></i>
							</div>
						</div>
					</div>
				</nav>
			</div>	
		</div>

		<!-- Header Mobile -->
		<div class="wrap-header-mobile">
			<!-- Logo moblie -->		
			<div class="logo-mobile">
				<a href="<?= base_url(); ?>"><img src="<?= media(); ?>/images/logo.png" alt="Tienda Virtual"></a>
			</div>

			<!-- Icon header -->
			<div class="wrap-icon-header flex-w flex-r-m m-r-15">
					<div class="icon-header-item c12 hov-cli trans-04 p-r-11 js-show-modal-search">
						<i class="zmdi zmdi-search"></i>
					</div>
					<?php if($data['page_name'] != "carrito" && $data['page_name'] != "procesarpago"){ ?>
					<div class="cantCarrito icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-1-20 icon-header-noti js-show-cart" data-notify="<?= $cantCarrito; ?>">
						<i class="zmdi zmdi-shopping-cart"></i>
					</div>
					<?php }?>
			</div>

			<!-- Button show menu -->
			<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
				<span class="hamburger-box">
					<span class="hamburger-inner"></span>
				</span>
			</div>
		</div>
		<!-- Sidebar -->
<aside class="wrap-sidebar js-sidebar">
	<div class="s-full js-hide-sidebar"></div>

	<div class="sidebar flex-col-l p-t-22 p-b-25">
		<div class="flex-r w-full p-b-30 p-r-27">
			<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-sidebar">
				<i class="zmdi zmdi-close"></i>
			</div>
		</div>

		<div class="sidebar-content flex-w w-full p-lr-65 js-pscroll">
			<ul class="sidebar-link w-full">
				<li class="p-b-13">
					<p>
						<?php if(isset($_SESSION['login'])){ ?>
						Bienvenido: <?= $_SESSION['userData']['nombres'].' '.$_SESSION['userData']['apellidos'] ?>
						<?php } ?>
					</p>
				</li>
				<li class="p-b-13">
					<a href="<?= base_url(); ?>" class="stext-102 cl2 hov-cl1 trans-04">
						Inicio
					</a>
				</li>

				<li class="p-b-13">
					<a href="<?= base_url(); ?>/tienda" class="stext-102 cl2 hov-cl1 trans-04">
						Tienda
					</a>
				</li>

				<li class="p-b-13">
				<?php if(isset($_SESSION['login'])){ ?>
					<a href="<?= base_url(); ?>/login" class="stext-102 cl2 hov-cl1 trans-04">
						Mi cuenta
					</a>
				<?php } ?>
				</li>

				<li class="p-b-13">
					<a href="<?= base_url(); ?>/nosotros" class="stext-102 cl2 hov-cl1 trans-04">
						Nosotros
					</a>
				</li>

				<li class="p-b-13">
					<a href="<?= base_url(); ?>/contacto" class="stext-102 cl2 hov-cl1 trans-04">
						Contacto
					</a>
				</li>

				<li class="p-b-13">
					<a href="#" class="stext-102 cl2 hov-cl1 trans-04" data-toggle="modal" data-target="#modalAyuda">
						Ayuda y Preguntas Frecuentes
					</a>
				</li>

				<li class="p-b-13">
				<?php if(isset($_SESSION['login'])){ ?>
					<a href="<?= base_url() ?>/logout" class="stext-102 cl2 hov-cl1 trans-04">
						Salir
					</a>
				<?php }else{ ?>
					<a href="<?= base_url() ?>/login" class="stext-102 cl2 hov-cl1 trans-04">
						Iniciar Sesión
					</a>
				<?php } ?>
				</li>
			</ul>

			<!-- <div class="sidebar-gallery w-full p-tb-30">
				<span class="mtext-101 cl5">
					@ CozaStore
				</span>

				<div class="flex-w flex-sb p-t-36 gallery-lb">
					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-01.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-01.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-02.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-02.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-03.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-03.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-04.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-04.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-05.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-05.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-06.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-06.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-07.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-07.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-08.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-08.jpg');"></a>
					</div>

					<div class="wrap-item-gallery m-b-10">
						<a class="item-gallery bg-img1" href="<?=media()?>/tienda/images/gallery-09.jpg" data-lightbox="gallery" 
						style="background-image: url('<?=media()?>/tienda/images/gallery-09.jpg');"></a>
					</div>
				</div>
			</div>

			<div class="sidebar-gallery w-full">
				<span class="mtext-101 cl5">
					About Us
				</span>

				<p class="stext-108 cl6 p-t-27">
					Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur maximus vulputate hendrerit. Praesent faucibus erat vitae rutrum gravida. Vestibulum tempus mi enim, in molestie sem fermentum quis. 
				</p>
			</div> -->
		</div>
	</div>
</aside>


		<!-- Menu Mobile -->
		<div class="menu-mobile">
			<ul class="topbar-mobile">
				<li>
					<div class="left-top-bar">
						<?php if(isset($_SESSION['login'])){ ?>
						Bienvenido: <?= $_SESSION['userData']['nombres'].' '.$_SESSION['userData']['apellidos'] ?>
						<?php } ?>
					</div>
				</li>

				<li>
					<div class="right-top-bar flex-w h-full">
						<a href="#" class="flex-c-m p-lr-10 trans-04" data-toggle="modal" data-target="#modalAyuda">
							Ayuda y Preguntas frecuentes
						</a>
						<?php if(isset($_SESSION['login'])){ ?>
						<a href="<?= base_url() ?>/dashboard" class="flex-c-m p-lr-10 trans-04">
							Mi Cuenta
						</a>
						<?php } ?>
						<?php if(isset($_SESSION['login'])){ ?>
						<a href="<?= base_url() ?>/logout" class="flex-c-m p-lr-10 trans-04">
							Salir
						</a>
						<?php }else{ ?>
						<a href="<?= base_url() ?>/login" class="flex-c-m p-lr-10 trans-04">
							Iniciar Sesión
						</a>
						<?php } ?>
					</div>
				</li>
			</ul>
			<ul class="main-menu-m">
				<li>
					<a href="<?= base_url(); ?>">Inicio</a>
				</li>

				<li>
					<a href="<?= base_url(); ?>/tienda">Tienda</a>
				</li>

				<li>
					<a href="<?= base_url(); ?>/carrito">Carrito</a>
				</li>

				<li>
					<a href="<?= base_url(); ?>/nosotros">Nosotros</a>
				</li>

				<li>
					<a href="<?= base_url(); ?>/servicios">Servicios</a>
				</li>

				<li>
					<a href="<?= base_url(); ?>/contacto">Contacto</a>
				</li>
			</ul>
		</div>

		<!-- Modal Search -->
		<div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
			<div class="container-search-header">
				<button class="flex-c-m btn-hide-modal-search trans-04">
					<i class="zmdi zmdi-close"></i>
				</button>

				<form class="wrap-search-header flex-w p-l-15" method="get" action="<?= base_url() ?>/tienda/search">
						<button class="flex-c-m trans-04">
							<i class="zmdi zmdi-search"></i>
						</button>
						<input type="hidden" name="p" value="1">
						<input class="plh3" type="text" name="b" placeholder="Buscar...">
				</form>
			</div>
		</div>
	</header>

	<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">
					Tu Carrito
				</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			
			<div id="productosCarrito" class="header-cart-content flex-w js-pscroll">
				<?php getModal('modalCarrito',$data); ?>
			</div>
		</div>
	</div>