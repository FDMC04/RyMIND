<?php   
  headerAdmin($data); 
?>
    <main class="app-content">
      <div class="app-title">
        <div>
          <h1>
            <i class="fa-solid fa-file-text-o"></i> 
            <?= $data['page_title'] ?>
          </h1>
          <p>Start a beautiful journey here</p>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?= base_url(); ?>/paginas"><?= $data['page_title'] ?></a></li>
        </ul>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <form id="formPaginas" name="formPaginas" class="form-horizontal">
              <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son obligatorios.</p>
              <div class="row">
                <div class="col-md-10">
                  <div class="form-group">
                    <label class="control-label">Titulo <span class="required">*</span></label>
                    <input class="form-control" id="txtTitulo" name="txtTitulo" type="text" required="">
                  </div>
                  <div class="form-group">
                    <label class="control-label">Contenido </label>
                    <textarea rows="4" class="form-control" id="txtContenido" name="txtContenido" ></textarea>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="row">
                    <div class="form-group col-md-12">
                        <label for="listStatus">Estado <span class="required">*</span></label>
                        <select class="form-control selectpicker" id="listStatus" name="listStatus" required="">
                          <option value="1">Activo</option>
                          <option value="2">Inactivo</option>
                        </select>
                    </div>
                  </div>
                  <div class="row">
                    <div class="form-group col-md-12">
                      <button id="btnActionForm" class="btn btn-primary btn-lg btn-block" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span></button>
                    </div>
                  </div>  
                </div>
              </div>
              <div class="tile-footer">
                <div class="form-group col-md-12">
                  <div id="containerGallery">
                    <h4>Portada</h4>
                    <span>Tamaño sugerido (1920px x 239px)</span>
                  </div>
                  <hr>
                  <div id="containerImages">
                    <div class="photo">
                        <!-- <label for="foto">Foto (570x380)</label> -->
                        <div class="prevPhoto prevPortada">
                          <span class="delPhoto">X</span>
                          <label for="foto"></label>
                          <div>
                          </div>
                        </div>
                        <div class="upimg">
                          <input type="file" name="foto" id="foto">
                        </div>
                        <div id="form_alert"></div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>
<?php footerAdmin($data); ?>