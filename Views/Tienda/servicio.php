<?php   
	headerTienda($data); 
	$arrProducto = $data['producto'];
	$arrProductos = $data['productos'];
	$arrImages = $arrProducto['images'];
	// $rutacategoria = $arrProducto['categoriaid'].'/'.$arrProducto['ruta_categoria'];
	$urlShared = base_url()."/tienda/producto/".$arrProducto['idproducto']."/".$arrProducto['ruta'];
?>
<div class=""></div>
<br>
<br>
<br>
<hr>
	<!-- breadcrumb -->
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="<?= base_url();  ?>" class="stext-109 cl8 hov-cl1 trans-04">
				Inicio
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<a href="<?= base_url() ?>/servicios" class="stext-109 cl8 hov-cl1 trans-04">
				<?= $arrProducto['categoria'];  ?> 
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
				<?= $arrProducto['nombre'];  ?>
			</span>
		</div>
	</div>
		

	<!-- Product Detail -->
	<section class="sec-product-detail bg0 p-t-65 p-b-60">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-lg-7 p-b-30">
					<div class="p-l-25 p-r-30 p-lr-0-lg">
						<div class="wrap-slick3 flex-sb flex-w">
							<div class="wrap-slick3-dots"></div>
							<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

							<div class="slick3 gallery-lb">
								<?php  
									if(!empty($arrImages)){
										for ($img=0; $img < count($arrImages) ; $img++) { 
								?>
											<div class="item-slick3" data-thumb="<?= $arrImages[$img]['url_image']; ?>">
												<div class="wrap-pic-w pos-relative">
													<img src="<?= $arrImages[$img]['url_image']; ?>" alt="IMG-PRODUCT">

													<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" href="<?= $arrImages[$img]['url_image']; ?>">
														<i class="fa fa-expand"></i>
													</a>
												</div>
											</div>
								<?php 
										}
									}
								?>
							</div>
						</div>
					</div>
				</div>
					
				<div class="col-md-6 col-lg-5 p-b-30">
					<div class="p-r-50 p-t-5 p-lr-0-lg">
						<h4 class="mtext-105 cl2 js-name-detail p-b-14">
							<?= $arrProducto['nombre'];  ?>
						</h4>

						<!-- <p class="stext-102 cl3 p-t-23"> -->
							<?= $arrProducto['descripcion']; ?>
						<!-- </p> -->
						
						<!--  -->
						<div class="p-t-33">

								<form id="formServicio" name="formServicio" class="form-horizontal">
									<input type="hidden" name="txtNombre" id="txtNombre" value="<?= $arrProducto['nombre']; ?>">
									<div class="form-group">
										<label for="txtCorreo" class="control-label">Correo: </label>
										<input class="form-control valid validEmail" type="text" id="txtCorreo" name="txtCorreo" placeholder="ejemplo@gmail.com">
									</div>
									<div class="form-group">
										<label for="txtDireccion" class="control-label">Dirección: </label>
										<input class="form-control" id="txtDireccion" name="txtDireccion" type="text" placeholder="Olmo 110, Provileon, 67755 Linares, N.L." required>
									</div>
									<div class="form-group">
										<label for="txtInformacion" class="control-label">Datos para la cotización: </label>
										<textarea class="form-control" id="txtInformacion" name="txtInformacion" rows="2" placeholder="Marca, Modelo, # de Serie, Falla" required></textarea>
									</div>
									<div class="flex-w flex-r-m p-b-10">
										<div class="size-204 flex-w flex-m respon6-next">
											<button type="submit" id="" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 ">
												Enviar Datos
											</button>
										</div>
									</div>	
								</form>
						</div>

						<!--  -->
						<div class="flex-w flex-m p-l-100 p-t-40 respon7">
							<div class="flex-m bor9 p-r-10 m-r-11">
								Compartir en:
							</div>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Facebook"
							onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=<?=$urlShared;?>&t=<?= $arrProducto['nombre'] ?>','ventanacompartir','toolbar=0, status=0, width=650, height=450');"
							>
								<i class="fa fa-facebook"></i>
							</a>

							<a href="https;//twitter.com/intent/tweet?text=<?= $arrProducto['nombre'] ?>&url=<?=$urlShared;?>&hashtags=<?= SHAREDHASH; ?>" target="_blank" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Twitter">
								<i class="fa fa-twitter"></i>
							</a>

							<a href="https://api.whatsapp.com/send?text=<?= $arrProducto['nombre'] .' '.$urlShared?>" target="_blank" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Whatsapp">
								<i class="fab fa-whatsapp" aria-hidden="true"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="bg6 flex-c-m flex-w size-302 m-t-73 p-tb-15">
			<h3>Servicios Relacionados</h3>
		</div>
	</section>


	<!-- Related Products -->
	<section class="sec-relate-product bg0 p-t-45 p-b-105">
		<div class="container">
			<!-- Slide2 -->
			<div class="wrap-slick2">
				<div class="slick2">

					<?php  
					if(!empty($arrProductos)){
						for ($p=0; $p < count($arrProductos) ; $p++) {
							$ruta = $arrProductos[$p]['ruta'];
							if(count($arrProductos[$p]['images']) > 0 ){
								$portada = $arrProductos[$p]['images'][0]['url_image'];
							}else{
								$portada = media().'images/uploads/portada_categoria.png';
							}
					?>
							<div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
								<!-- Block2 -->
								<div class="block2">
									<div class="block2-pic hov-img0">
										<img src="<?= $portada ?>" alt="<?= $arrProductos[$p]['nombre'] ?>">

										<a href="<?= base_url().'/tienda/producto/'.$arrProductos[$p]['idproducto'].'/'.$ruta;  ?>" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
											Ver Producto
										</a>
									</div>

									<div class="block2-txt flex-w flex-t p-t-14">
										<div class="block2-txt-child1 flex-col-l ">
											<a href="<?= base_url().'/tienda/producto/'.$arrProductos[$p]['idproducto'].'/'.$ruta;  ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
												<?= $arrProductos[$p]['nombre'] ?>
											</a>

											<span class="stext-105 cl3">
												<?= SMONEY.formatMoney($arrProductos[$p]['precio']); ?>
											</span>
										</div>

										<div class="block2-txt-child2 flex-r p-t-3">
											<a  id="<?= openssl_encrypt($arrProductos[$p]['idproducto'],METHODENCRIPT,KEY); ?>" pr="1" href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2 js-addcart-detail icon-header-item cl2 jov-cl1 trans-04 p-l-22 p-r-11">
												<i class="zmdi zmdi-shopping-cart"></i>
											</a>
										</div>
									</div>
								</div>
							</div>
					<?php  
						}
					}
					?>

				</div>
			</div>
		</div>
	</section>
<?php footerTienda($data); ?>