<?php   
	headerTienda($data); 
//   $banner = media()."tienda/images/bg-02.jpg";
	$banner = $data['page']['portada'];
	$idpagina = $data['page']['idpost'];
?>
<!-- <script>
    document.querySelector('header').classList.add('header-v4');
</script> -->
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url(<?= $banner ?>);">
		<h2 class="ltext-105 cl0 txt-center">
			<?= $data['page']['titulo'] ?>
		</h2>
	</section>	

	<?php 
		if(viewPage($idpagina)){
			echo $data['page']['contenido'];
		}
		else{
			?>
			<div>
				<div class="container-fluid py-5 text-center">
					<img style="height: 300px" src="<?= media() ?>images/ZonaConstruccion.jpg" alt="En Construcción"><br><br>
					<h3>La pagina se encuentra en mantenimiento... <br> estamos trabajando para usted</h3>
				</div>
			</div>
		<!-- <br>
		<h1 class="textcenter">PÁGINA EN CONSTRUCCIÓN</h1>
		<br> -->
	
<?php 
		}
	footerTienda($data);
?>