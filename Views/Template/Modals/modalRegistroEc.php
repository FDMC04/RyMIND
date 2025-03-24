<div class="modal fade" id="modalRegistroEc" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" >
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title fs-5" id="titleModal">Nuevo Registro</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="tile">
            <div class="title-body">
              <form id="formRegistroEc" name="formRegistroEc" class="form-horizontal">
              <input type="hidden" name="modal" id="modal" value="0">
              <!-- <input type="hidden" name="idArtEd" id="idArtEd" value=""> -->
              <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son obligatorios.</p>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="txtRemision"># Remisión:</label>
                    <input type="text" class="form-control" id="txtRemision" name="txtRemision">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="txtReporte"># Reporte:</label>
                    <input type="text" class="form-control" id="txtReporte" name="txtReporte">
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label for="txtDescripcion">Descripción: <span class="required">*</span></label>
                    <textarea name="txtDescripcion" id="txtDescripcion" class="form-control" required=""></textarea>
                  </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="listEmpresa">Empresa: <span class="required">*</span></label>
                        <select data-live-search="true" name="listEmpresa" id="listEmpresa" class="form-control" required="">
                        </select>
                    </div>
                </div>

                <div class="form-row SelectUsuario">
                    <div class="form-group col-md-12">
                        <label for="listUsuario">Usuario: <span class="required">*</span></label>
                        <select data-live-search="true" name="listUsuario" id="listUsuario" class="form-control" required="">
                        </select>
                    </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="txtFechaCot">Fecha Cotización: <span class="required">*</span></label>
                    <input type="date" class="form-control" id="txtFechaCot" name="txtFechaCot" required="">
                  </div>
                    <div class="form-group col-md-6">
                        <label for="txtCotizacion">Cotización: <span class="required">*</span></label>
                        <input type="text" class="form-control" id="txtCotizacion" name="txtCotizacion" required="">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtOc">Orden de Compra:</label>
                        <input type="text" class="form-control" id="txtOc" name="txtOc" >
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtFactura">Factura:</label>
                        <input type="text" class="form-control" id="txtFactura" name="txtFactura">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtImporte">Importe: <span class="required">*</span></label>
                        <input type="number" step="0.01" min="1" class="form-control" id="txtImporte" name="txtImporte" required="">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtAbono">Abono:</label>
                        <input type="number" step="0.01" min="1" class="form-control" id="txtAbono" name="txtAbono">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtFechaPago">Fecha de Pago:</label>
                        <input type="date" class="form-control" id="txtFechaPago" name="txtFechaPago" >
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtComplemento">Complemento:</label>
                        <input type="text" class="form-control" id="txtComplemento" name="txtComplemento">
                    </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-12">
                      <label for="txtComentario">Comentario:</label>
                      <textarea class="form-control" id="txtComentario" name="txtComentario" ></textarea>
                  </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="listStatus">Estado</label>
                        <select name="listStatus" id="listStatus" class="form-control selectpicker">
                        <option value="1">SIN ORDEN</option>
                        <option value="2">FALTA FACTURAR</option>
                        </select>
                    </div>
                </div>

                <div class="tile-footer textcenter">
                  <button id="btnActionForm" class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span></button>&nbsp;&nbsp;&nbsp;

                  <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
                </div>
              </form>
            </div>
          </div>
      </div>
    </div>
  </div>
</div>