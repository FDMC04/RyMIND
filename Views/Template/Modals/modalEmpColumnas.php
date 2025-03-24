<div class="modal fade" id="modalFormColumnas" tabindex="-1" role="dialog" aria-labelledby="modalColumnasLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title h4">Configuración de Columnas para la Empresa</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
        </button>
      </div>

      <div class="modal-body">
        
        <div class="col-md-12">
          <div class="tile">
            <form action="" id="formColumnas" name="formColumnas">
                <input type="hidden" name="idemp" id="idemp">
              <!-- Input oculto con el ID de la empresa -->

                <div class="table-responsive">
                    <div class="d-flex flex-wrap gap-2 p-3" id="tbodyColumnas">
                        <!-- Aquí van los checkboxes dinámicos -->
                    </div>
                </div>

              <div class="text-center">
                <button class="btn btn-success" type="submit"><i class="fa fa-fw fa-lg fa-check-circle" aria-hidden="true"></i> Guardar</button>
                <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="app-menu__icon fas fa-sign-out-alt" aria-hidden="true"></i> Salir</button>
              </div>
            </form>
          </div>
        </div>
      </div>    

    </div>
  </div>
</div>
