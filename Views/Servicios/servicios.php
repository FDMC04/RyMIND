<?php   
	headerTienda($data); 
    $banner = $data['page']['portada'];
    $idpagina = $data['page']['idpost'];
	$arrServicios = $data['servicios'];
    $data['servicios'] = $arrServicios;

	// $arrImages = $arrProducto['images'];
?>
<!-- <script>
    document.querySelector('header').classList.add('header-v4');
</script> -->
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url(<?= $banner ?>);">
		<h2 class="ltext-105 cl0 txt-center">
			<?= $data['page']['titulo'] ?>
		</h2>
	</section>	
	<div class="bg0 m-t-23 p-b-140">
        <div class="container">
            <div class="row isotope-grid">
                <?php 
                // if(!empty($arrProductos)){
                    if(count($arrServicios) > 0){
                        for ($p=0; $p < count($arrServicios) ; $p++) {
                            $ruta = $arrServicios[$p]['ruta'];
                            if(count($arrServicios[$p]['images']) > 0 ){
                                $portada = $arrServicios[$p]['images'][0]['url_image'];
                            }else{
                                $portada = media().'images/uploads/portada_categoria.png';
                            }
                ?>
                        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item women">
                            <!-- Block2 -->
                            <div class="block2">
                                <div class="block2-pic hov-img0">
                                    <img src="<?= $portada ?>" alt="<?= $arrServicios[$p]['nombre'] ?>">
                                    <a href="<?= base_url().'/tienda/servicio/'.$arrServicios[$p]['idproducto'].'/'.$ruta;  ?>" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
                                        Cotizar
                                    </a>
                                </div>

                                <div class="block2-txt flex-w flex-t p-t-14">
                                    <div class="block2-txt-child1 flex-col-l ">
                                        <a href="<?= base_url().'/tienda/servicio/'.$arrServicios[$p]['idproducto'].'/'.$ruta;  ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                            <?= $arrServicios[$p]['nombre'] ?>
                                        </a>

                                        <span class="stext-105 cl3">
                                        <?= $arrServicios[$p]['desc_corta'] ?>
                                        </span>
                                    </div>

                                </div>
                            </div>
                        </div>
                <?php 
                        }
                    }else{
                ?>
                <p>No hay productos para mostrar <a href="<?= base_url() ?>/tienda">Ver productos</a></p>
                <?php
                    }
                // }else{
                // 	echo "No hay productos para mostrar.";
                // }
                ?>

            </div>

            <!-- Load more -->
            <?php
                if(count($data['servicios']) > 0){
                    $prevPagina = $data['pagina'] - 1;
                    $nextPagina = $data['pagina'] + 1;
            ?>
            <div class="flex-c-m flex-w w-full p-t-45">
                <?php if($data['pagina'] > 1){ ?>
                <a href="<?= base_url() ?>/servicios/page/<?= $prevPagina ?>" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
                    <i class="fas fa-chevron-left"></i> &nbsp;
                    Anterior
                </a> &nbsp; &nbsp;
                <?php } ?>
                <?php if($data['pagina'] != $data['total_paginas']){ ?>
                <a href="<?= base_url() ?>/servicios/page/<?= $nextPagina ?>" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
                    Siguiente &nbsp;
                    <i class="fas fa-chevron-right"></i>
                </a>
                <?php } ?>
            </div>
            <?php
                }
            ?>

        </div>
    </div>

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
<?php 
		}
	footerTienda($data);
?>