<!-- Modal -->
<div class="modal fade" id="modalFormServicios" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nuevo Servicio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formServicios" name="formServicios" class="form-horizontal">
          <input type="hidden" id="idServicio" name="idServicio" value="">

          <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son obligatorios.</p>

          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label class="control-label">Nombre Servicio <span class="required">*</span></label>
                <input class="form-control" id="txtNombreSer" name="txtNombreSer" type="text" required="">
              </div>
              <div class="form-group">
                <label class="control-label">Descripción Servicio <span class="required">*</span></label>
                <input class="form-control" id="txtDescSer" name="txtDescSer" type="text" required="" maxlength="50">
              </div>
              <div class="form-group">
                <label class="control-label">Descripción Larga </label>
                <textarea rows="4" class="form-control" id="txtDescripcionSer" name="txtDescripcionSer"></textarea>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="txtCodigoSer" class="control-label">Código <span class="required">*</span></label>
                <input type="text" class="form-control" id="txtCodigoSer" name="txtCodigoSer" placeholder="Código de barra" required="">
                <br>
                <div id="divBarCodeSer" class="notBlock textcenter">
                  <div id="printCodeSer">
                    <svg id="barcode"></svg>
                  </div>
                  <button class="btn btn-success btn-sm" type="button" onClick="fntPrintBarcode('#printCodeSer')"><i class="fas fa-print"></i> Imprimir</button>
                </div>
              </div>
              <div class="row">
                <!-- <div class="form-group col-md-6">
                  <label for="listCategoriaSer" class="control-label">Categoría <span class="required">*</span></label>
                  <select name="listCategoriaSer" id="listCategoriaSer" class="form-control" data-live-search="true" required=""></select>
                </div> -->
                <div class="form-group col-md-12">
                    <label for="listStatusSer">Estado <span class="required">*</span></label>
                    <select class="form-control selectpicker" id="listStatusSer" name="listStatusSer" required="">
                      <option value="1">Activo</option>
                      <option value="2">Inactivo</option>
                    </select>
                </div>
              </div>
               <div class="row">
                <div class="form-group col-md-6">
                  <button id="btnActionForm" class="btn btn-primary btn-lg btn-block" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span></button>
                </div>
                <div class="form-group col-md-6">
                  <button class="btn btn-danger btn-lg btn-block" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
                </div>
                </div>  
            </div>
          </div>
          <div class="tile-footer">
            <div class="form-group col-md-12">
              <div id="containerGallerySer">
                <span>Agregar foto (440 x 545)</span>
                <button class="btnAddImageSer btn btn-info btn-sm" type="button">
                  <i class="fas fa-plus"></i>
                </button>
              </div>
              <hr>
              <div id="containerImagesSer">
                <!-- <div id="div24">
                  <div class="prevImage">
                    <img class="loading" src="<?= media(); ?>/images/loading.svg">
                  </div>
                  <input type="file" name="foto" id="img1" class="inputUploadfile">
                  <label for="img1" class="btnUploadfile"><i class="fas fa-upload"></i></label>
                  <button class="btnDeleteImage" type="button" onclick="fntDelItem('div24')"><i class="fas fa-trash-alt"></i></button>
                </div> -->
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalViewServicio" tabindex="-1" role="dialog" aria-hidden="true"> 
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="titleModal">Datos del Servicio</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tbody>
            <tr><td><strong>Código:</strong></td><td id="celCodigoSer"></td></tr>
            <tr><td><strong>Nombre:</strong></td><td id="celNombreSer"></td></tr>
            <tr><td><strong>Descripción corta:</strong></td><td id="celDescSer"></td></tr>
            <tr><td><strong>Categoría:</strong></td><td id="celCategoriaSer"></td></tr>
            <tr><td><strong>Status:</strong></td><td id="celStatusSer"></td></tr>
            <tr><td><strong>Descripción larga:</strong></td><td id="celDescripcionSer"></td></tr>
            <tr><td><strong>Imágenes:</strong></td><td id="celFotosSer"></td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


