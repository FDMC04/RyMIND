<div class="modal fade" id="modalRegistroEcEd" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" >
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerUpdate">
        <h5 class="modal-title fs-5" id="titleModal">Editar Registro</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="tile">
            <div class="title-body">
              <form id="formRegistroEcEd" name="formRegistroEcEd" class="form-horizontal">
              <input type="hidden" name="modal" id="modal" value="1">
              <input type="hidden" name="idArtEd" id="idArtEd" value="">
              <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son obligatorios.</p>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="txtRemisionEd"># Remisión:</label>
                    <input type="text" class="form-control" id="txtRemisionEd" name="txtRemisionEd">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="txtReporteEd"># Reporte:</label>
                    <input type="text" class="form-control" id="txtReporteEd" name="txtReporteEd">
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label for="txtDescripcionEd">Descripción: <span class="required">*</span></label>
                    <textarea name="txtDescripcionEd" id="txtDescripcionEd" class="form-control" required=""></textarea>
                  </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="listEmpresaEd">Empresa: <span class="required">*</span></label>
                        <select data-live-search="true" name="listEmpresaEd" id="listEmpresaEd" class="form-control" required="">
                        </select>
                    </div>
                </div>

                <div class="form-row SelectUsuario">
                    <div class="form-group col-md-12">
                        <label for="listUsuarioEd">Usuario: <span class="required">*</span></label>
                        <select data-live-search="true" name="listUsuarioEd" id="listUsuarioEd" class="form-control" required="">
                        </select>
                    </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="txtFechaCotEd">Fecha Cotización: <span class="required">*</span></label>
                    <input type="date" class="form-control" id="txtFechaCotEd" name="txtFechaCotEd" required="">
                  </div>
                    <div class="form-group col-md-6">
                        <label for="txtCotizacionEd">Cotización: <span class="required">*</span></label>
                        <input type="text" class="form-control" id="txtCotizacionEd" name="txtCotizacionEd" required="">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtOcEd">Orden de Compra:</label>
                        <input type="text" class="form-control" id="txtOcEd" name="txtOcEd" >
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtFacturaEd">Factura:</label>
                        <input type="text" class="form-control" id="txtFacturaEd" name="txtFacturaEd">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtImporteEd">Importe: <span class="required">*</span></label>
                        <input type="number" step="0.01" min="1" class="form-control" id="txtImporteEd" name="txtImporteEd" required="">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtAbonoEd">Abono:</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="txtAbonoEd" name="txtAbonoEd">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtFechaPagoEd">Fecha de Pago:</label>
                        <input type="date" class="form-control" id="txtFechaPagoEd" name="txtFechaPagoEd" >
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtComplementoEd">Complemento:</label>
                        <input type="text" class="form-control" id="txtComplementoEd" name="txtComplementoEd">
                    </div>
                </div>
                
                <div class="form-row">
                  <div class="form-group col-md-12">
                      <label for="txtComentarioEd">Comentario:</label>
                      <textarea class="form-control" id="txtComentarioEd" name="txtComentarioEd" ></textarea>
                  </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="listStatusEd">Estado</label>
                        <select name="listStatusEd" id="listStatusEd" class="form-control selectpicker">
                        <option value="1">SIN ORDEN</option>
                        <option value="2">FALTA FACTURAR</option>
                        <option value="3">FACTURADO</option>
                        </select>
                    </div>
                </div>

                <div class="tile-footer textcenter">
                  <button id="btnActionForm" class="btn btn-info" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span></button>&nbsp;&nbsp;&nbsp;

                  <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
                </div>
              </form>
            </div>
          </div>
      </div>
    </div>
  </div>
</div>