<?php   
	headerTienda($data); 
    $banner = $data['page']['portada'];
    $idpagina = $data['page']['idpost'];
?>
<script>
    document.querySelector('header').classList.add('header-v4');
</script>

<div class="container text-center">
	<main class="app-content">
		<div class="page-error tile">
			<?= $data['page']['contenido'] ?>
			<p><a class="btn btn-dark" href="javascript:window.history.back();">Volver</a></p>
		</div>
	</main>
</div>

<?php 
	footerTienda($data);
?>