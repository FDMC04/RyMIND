let tableInventario;
let exportColumns = [];
// let isModalOpen = false;
let rowTable = "";
let selectEmp = document.querySelector('#listEmpresa').value;
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function(){
    let selectEmp = document.querySelector('#listEmpidTabla').value;
    tableInventario = $('#tableEc').DataTable({
		"aProcessing": true,
		"aServerSide": true,
		"language": {
			"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json",
			"emptyTable": "No hay registros disponibles"
		},
		"ajax": {
			"url": base_url + "/Ec/getArticulos/" + selectEmp,
			"dataSrc": ""
		},
		"columns": [
			{"data": "idarticulo"},
			{"data": "remision"},
			{"data": "reporte"},
			{"data": "descripcion"},
			{"data": "nombreemp"},
			{"data": "nombreusuario"},
			{"data": "fechacot"},
			{"data": "cotizacion"},
			{"data": "oc"},
			{"data": "factura"},
			{"data": "importe"},
			{"data": "iva"},
			{"data": "abono"},
			{"data": "restan"},
			{"data": "fechapago"},
			{"data": "complemento"},
			{"data": "comentario"},
			{"data": "status", "render": function (data, type, row) { return data; }},
			{"data": "options", "render": function (data, type, row) { return data; }}
		],
		"columnDefs": [
			{ 'className': "textcenter", "targets": [6] },
			{ "width": "70px", "targets": 0 }, // ID
			{ "width": "100px", "targets": 3 }, // Descripcion
			{ "width": "120px", "targets": 4 }, // Empresa
			{ "width": "120px", "targets": 5 }  // Usuario
		],
		"dom": 'lBfrtip',
		"buttons": [
			{
				"extend": "copyHtml5",
				"text": "<i class='far fa-copy'></i> Copiar",
				"className": "btn btn-secondary",
				"exportOptions": {
					"columns": [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17] // Excluir options (17)
				}
			},
			{
				"extend": "excelHtml5",
				"text": "<i class='fas fa-file-excel'></i> Excel",
				"className": "btn btn-success",
				"exportOptions": {
					"columns": [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17]
				}
			},
			{
				"extend": "pdfHtml5",
				"text": "<i class='fas fa-file-pdf'></i> PDF",
				"className": "btn btn-danger",
				"exportOptions": {
					"columns": [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17]
				},
				"orientation": "landscape", // Horizontal
				"pageSize": "A4",
				"customize": function (doc) {
					doc.styles.tableHeader = {
						bold: true,
						fontSize: 9,
						color: 'white',
						fillColor: '#2d4154',
						alignment: 'center'
					};
					doc.defaultStyle.fontSize = 8;
					doc.pageMargins = [20, 20, 20, 20]; // Márgenes
					var objLayout = {};
					objLayout['hLineWidth'] = function(i) { return .5; };
					objLayout['vLineWidth'] = function(i) { return .5; };
					objLayout['hLineColor'] = function(i) { return '#aaa'; };
					objLayout['vLineColor'] = function(i) { return '#aaa'; };
					objLayout['paddingLeft'] = function(i) { return 4; };
					objLayout['paddingRight'] = function(i) { return 4; };
					doc.content[1].layout = objLayout;
				}
			},
			{
				"extend": "csvHtml5",
				"text": "<i class='fas fa-file-csv'></i> CSV",
				"className": "btn btn-info",
				"exportOptions": {
					"columns": [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17]
				}
			}
		],
		"responsive": true,
		"bDestroy": true,
		"iDisplayLength": 10,
		"order": [[0, "desc"]]
	});

	$('#listEmpidTabla').on('change', function() {
		let empresa = $(this).val();
		if (empresa == "") {
			empresa = "all"; 
		}
	
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Empresas/getColumnasEmp/'+empresa;
		request.open("GET", ajaxUrl, true);
		request.send();
	
		request.onreadystatechange = function(){
			if(request.readyState == 4 && request.status == 200){
				let objData = JSON.parse(request.responseText);
		
				if(objData.status){
					let data = objData.data;
		
					let columnas = {
						"idarticulo": 0,
						"remision": 1,
						"reporte": 2,
						"descripcion": 3,
						"empresaid": 4,
						"usuarioid": 5,
						"fechacot": 6,
						"cotizacion": 7,
						"oc": 8,
						"factura": 9,
						"importe": 10,
						"iva": 11,
						"abono": 12,
						"restan": 13,
						"fechapago": 14,
						"complemento": 15,
						"comentario": 16,
						"status": 17,
						"options": 18
					};
		
					// Limpiar exportColumns
					exportColumns = [];
		
					// Destruir la tabla
					tableInventario.destroy();
		
					// Definir url dependiendo si hay datos o no
					let urlTabla = (empresa == "all") ? base_url + "/Ec/getArticulos/all" : base_url + "/Ec/getArticulos/" + empresa;
		
					// Re inicializarla
					tableInventario = $('#tableEc').DataTable({
						"aProcessing": true,
						"aServerSide": true,
						"language": {
							"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json",
							"emptyTable": "No hay registros disponibles"
						},
						"ajax": {
							"url": urlTabla,
							"dataSrc": ""
						},
						"columns": [
							{"data": "idarticulo"},
							{"data": "remision"},
							{"data": "reporte"},
							{"data": "descripcion"},
							{"data": "nombreemp"},
							{"data": "nombreusuario"},
							{"data": "fechacot"},
							{"data": "cotizacion"},
							{"data": "oc"},
							{"data": "factura"},
							{"data": "importe"},
							{"data": "iva"},
							{"data": "abono"},
							{"data": "restan"},
							{"data": "fechapago"},
							{"data": "complemento"},
							{"data": "comentario"},
							{"data": "status", "render": function (data, type, row) { return data; }},
							{"data": "options", "render": function (data, type, row) { return data; }}
						],
						"columnDefs": [
							{ 'className': "textcenter", "targets": [6] }
						],
						'dom': 'lBfrtip',
						'buttons': [
							{
								"extend": "copyHtml5",
								"text": "<i class='far fa-copy'></i> Copiar",
								"className": "btn btn-secondary",
								"exportOptions": {
									"columns": exportColumns
								}
							},
							{
								"extend": "excelHtml5",
								"text": "<i class='fas fa-file-excel'></i> Excel",
								"className": "btn btn-success",
								"exportOptions": {
									"columns": exportColumns
								}
							},
							{
								"extend": "pdfHtml5",
								"text": "<i class='fas fa-file-pdf'></i> PDF",
								"className": "btn btn-danger",
								"exportOptions": {
									"columns": exportColumns
								},
								"orientation": "landscape",
								"pageSize": "A4"
							},
							{
								"extend": "csvHtml5",
								"text": "<i class='fas fa-file-csv'></i> CSV",
								"className": "btn btn-info",
								"exportOptions": {
									"columns": exportColumns
								}
							}
						],
						"responsive": true,
						"bDestroy": true,
						"iDisplayLength": 10,
						"order": [[0, "desc"]]
					});
		
					// Aplicar visibilidad y exportColumns
					for (const key in columnas) {
						if (data.hasOwnProperty(key)) {
							let idx = columnas[key];
							let visible = data[key] == 1;
							tableInventario.column(idx).visible(visible);
							// No agregar la columna de opciones al exportar
							if (visible && idx !== 18) {
								exportColumns.push(idx);
							}
						}
					}
				} else {
					// ⚠️ Si viene con error, recargar todos los datos
					tableInventario.ajax.url(base_url + "/Ec/getArticulos/all").load();
				}
			}
		}
		
	});
	
	
	

	if(document.querySelector("#formEmpresa")){
		// funcion para crear usuarios
		let formEmpresa = document.querySelector("#formEmpresa");
		formEmpresa.onsubmit = function(e){
			e.preventDefault();
			let strNombre = document.querySelector('#txtNombreEmp').value;
			let strRFC = document.querySelector('#txtRFC').value;
			let intTelefono = document.querySelector("#txtTelefono").value;
			let strEmail = document.querySelector("#txtEmail").value;
            let intStatus = document.querySelector("#listStatus").value;

			if(strNombre == ''  || strRFC == '' || strEmail == '' || intTelefono == '' ){
				swal("Atencion", "Todos los campos son obligatorios.", "error");
				return false;
			}

			let elementsValid = document.getElementsByClassName("valid");
			for(let i = 0; i < elementsValid.length; i++)
			{
				if(elementsValid[i].classList.contains('is-invalid'))
				{
					swal("Atencion", "Por favor verifique los campos en rojo.", "error");
					return false;
				}
			}
			divLoading.style.display = "flex";

			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Empresas/setEmpresa';
			let formData = new FormData(formEmpresa);
			request.open("POST",ajaxUrl,true);
			request.send(formData);

			request.onreadystatechange = function () {
				if (request.readyState == 4 && request.status == 200) {
					try {
						let objData = JSON.parse(request.responseText);
						if (objData.status) {
							$('#modalFormEmpresa').modal('hide');
							formEmpresa.reset();
							swal("Empresa", objData.msg , "success");
						} else {
							swal("Error", objData.msg, "error");
						}
					} catch (e) {
						console.error("Error en la conversión JSON:", e);
						console.error("Texto recibido:", request.responseText);
					}
				}
				divLoading.style.display = "none";
				return false;
			}
			

		}
	}

	if(document.querySelector("#formEmpUsuario")){
		let formEmpUsuario = document.querySelector("#formEmpUsuario");
		formEmpUsuario.onsubmit = function(e){
			e.preventDefault();
			let intEmpresa = document.querySelector('#listEmpid').value;
			let strNombre = document.querySelector('#txtNombreU').value;
			let intTelefono = document.querySelector("#txtTelUsuario").value;
			let strEmail = document.querySelector("#txtCorreo").value;
			if(intEmpresa == '' || strNombre == ''  || strEmail == '' || intTelefono == '' ){
				swal("Atencion", "Todos los campos son obligatorios.", "error");
				return false;
			}
			let elementsValid = document.getElementsByClassName("valid");
			for(let i = 0; i < elementsValid.length; i++)
			{
				if(elementsValid[i].classList.contains('is-invalid'))
				{
					swal("Atencion", "Por favor verifique los campos en rojo.", "error");
					return false;
				}
			}
			divLoading.style.display = "flex";
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Empresas/setUsuario';
			let formData = new FormData(formEmpUsuario);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function () {
				if (request.readyState == 4 && request.status == 200) {
					try {
						let objData = JSON.parse(request.responseText);
						if (objData.status) {
							$('#modalFormEmpUsuario').modal('hide');
							formEmpUsuario.reset();
							swal("Empresa", objData.msg , "success");
						} else {
							swal("Error", objData.msg, "error");
						}
					} catch (e) {
						console.error("Error en la conversión JSON:", e);
						console.error("Texto recibido:", request.responseText);
					}
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	}

	if(document.querySelector("#formRegistroEc")){
		let formRegistroEc = document.querySelector("#formRegistroEc");
		formRegistroEc.onsubmit = function(e){
			e.preventDefault();
			let strDescripcion = document.querySelector('#txtDescripcion').value;
			let intEmpresa = document.querySelector("#listEmpresa").value;
			let intUsuario = document.querySelector("#listUsuario").value;
			let dateFechaCot = document.querySelector("#txtFechaCot").value;
			let strCotizacion = document.querySelector("#txtCotizacion").value;
			let intImporte = document.querySelector("#txtImporte").value;
			if(strDescripcion == ''  || intEmpresa == ''  || intUsuario == '' || dateFechaCot == '' || strCotizacion == '' || intImporte == '' ){
				swal("Atencion", "Los campos con asterisco son obligatorios.", "error");
				return false;
			}
			divLoading.style.display = "flex";
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Ec/setRegistro';
			let formData = new FormData(formRegistroEc);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function () {
				if (request.readyState == 4 && request.status == 200) {
					let objData = JSON.parse(request.responseText);
					if (objData.status) {
						$('#modalRegistroEc').modal('hide');
						formRegistroEc.reset();
						swal("Empresa", objData.msg , "success");
					} else {
						swal("Error", objData.msg, "error");
					}
					tableInventario.ajax.reload();
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	}

	if(document.querySelector("#formRegistroEcEd")){
		let formRegistroEcEd = document.querySelector("#formRegistroEcEd");
		formRegistroEcEd.onsubmit = function(e){
			e.preventDefault();
			let strDescripcion = document.querySelector('#txtDescripcionEd').value;
			let intEmpresa = document.querySelector("#listEmpresaEd").value;
			let intUsuario = document.querySelector("#listUsuarioEd").value;
			let dateFechaCot = document.querySelector("#txtFechaCotEd").value;
			let strCotizacion = document.querySelector("#txtCotizacionEd").value;
			let intImporte = document.querySelector("#txtImporteEd").value;
			if(strDescripcion == ''  || intEmpresa == ''  || intUsuario == '' || dateFechaCot == '' || strCotizacion == '' || intImporte == '' ){
				swal("Atencion", "Los campos con asterisco son obligatorios.", "error");
				return false;
			}
			divLoading.style.display = "flex";
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Ec/setRegistro';
			let formData = new FormData(formRegistroEcEd);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function () {
				if (request.readyState == 4 && request.status == 200) {
					let objData = JSON.parse(request.responseText);
					if (objData.status) {
						$('#modalRegistroEcEd').modal('hide');
						formRegistroEcEd.reset();
						swal("Empresa", objData.msg , "success");
					} else {
						swal("Error", objData.msg, "error");
					}
					tableInventario.ajax.reload();
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	}
}, false);

function fntEditRegistro(element, idarticulo) {
    rowTable = element.parentNode.parentNode.parentNode;

    let request = new XMLHttpRequest();
    let ajaxUrl = base_url + '/Ec/getEc/' + idarticulo;
    request.open("GET", ajaxUrl, true);
    request.send();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            let objData = JSON.parse(request.responseText);
            if (objData.status) {
                // Rellenar campos
                document.querySelector("#idArtEd").value = objData.data.idarticulo;
                document.querySelector("#txtRemisionEd").value = objData.data.remision;
                document.querySelector("#txtReporteEd").value = objData.data.reporte;
                document.querySelector("#txtDescripcionEd").value = objData.data.descripcion;
                document.querySelector("#txtFechaCotEd").value = objData.data.fechacot;
                document.querySelector("#txtCotizacionEd").value = objData.data.cotizacion;
                document.querySelector("#txtOcEd").value = objData.data.oc;
                document.querySelector("#txtFacturaEd").value = objData.data.factura;
                document.querySelector("#txtImporteEd").value = objData.data.importe;
                document.querySelector("#txtAbonoEd").value = objData.data.abono;
                document.querySelector("#txtFechaPagoEd").value = objData.data.fechapago;
                document.querySelector("#txtComplementoEd").value = objData.data.complemento;
                document.querySelector("#txtComentarioEd").value = objData.data.comentario;
                document.querySelector("#listStatusEd").value = objData.data.status;
                $('#listStatusEd').selectpicker('render');

                // Cargar empresas y usuarios en el modal edición
                cargarSelectEmpresasEditar(objData.data.empresaid, objData.data.usuarioid);

                // Mostrar modal edición
                $('#modalRegistroEcEd').modal('show');
            }
        }
    }
}




function openModalEmp(){
	rowTable = "";
	document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
	document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
	document.querySelector('#btnText').innerHTML = "Guardar";
	document.querySelector('#titleModal').innerHTML = "Nueva Empresa";
	document.querySelector('#formEmpresa').reset()
	$('#modalFormEmpresa').modal('show');
}

// function openModalUsu(){
// 	rowTable = "";
// 	document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
// 	document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
// 	document.querySelector('#btnText').innerHTML = "Guardar";
// 	document.querySelector('#titleModal').innerHTML = "Nuevo Usuario de Empresa";
// 	document.querySelector('#formEmpUsuario').reset()
//     fntEmpresaUsuario();
// 	$('#modalFormEmpUsuario').modal('show');
// }

function openModalUsu(){
	rowTable = "";
	document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
	document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
	document.querySelector('#btnText').innerHTML = "Guardar";
	document.querySelector('#titleModal').innerHTML = "Nuevo Usuario de Empresa";
	document.querySelector('#formEmpUsuario').reset(); // Limpia campos

	fntEmpresaUsuario('listEmpid'); // Llama a la función que carga las empresas

	// Reiniciar el select después de que se cargue
	setTimeout(() => {
		document.querySelector('#listEmpid').value = "";
		$('#listEmpid').selectpicker('refresh'); // Asegúrate que el plugin actualice visualmente
	}, 100); // Pequeño delay para que se carguen las opciones antes

	$('#modalFormEmpUsuario').modal('show');
}


function openModalREC(){
    rowTable = "";
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Guardar";
    document.querySelector('#titleModal').innerHTML = "Nuevo Registro";
    document.querySelector('.SelectUsuario').classList.add("notBlock");
    document.querySelector('#formRegistroEc').reset();

    // Vaciar selects
    $('#listEmpresa').empty().selectpicker('refresh');
    $('#listUsuario').empty().selectpicker('refresh');

    // ⚠️ IMPORTANTE: Abrir modal DESPUÉS de cargar empresas
    cargarSelectEmpresas("", "", function(){
        $('#modalRegistroEc').modal('show');
    });
}



window.addEventListener('load', function(){
    fntEmpresaUsuario('listEmpidTabla');
}, false);

// function fntEmpresaUsuario(){
// 	if(document.querySelector("#listEmpidTabla")){
// 		let ajaxUrl = base_url+'/Empresas/getSelectEmpresas';
// 		let request = (window.XMLHttpRequest) ? new XMLHttpRequest : new ActiveXObject('Microsoft.XMLHTTP');
// 		request.open("GET",ajaxUrl,true);
// 		request.send();
// 		request.onreadystatechange = function(){
// 			if(request.readyState == 4 && request.status == 200){
// 				document.querySelector('#listEmpidTabla').innerHTML = request.responseText;
// 				$('#listEmpidTabla').selectpicker('render');
// 			}
// 		}
// 	}
// }

// function fntEmpresaUsuario(){
// 	if(document.querySelector("#listEmpid")){
// 		document.querySelector('#listEmpid').innerHTML = ''; // Limpia opciones anteriores
// 		let ajaxUrl = base_url+'/Empresas/getSelectEmpresas';
// 		let request = (window.XMLHttpRequest) ? new XMLHttpRequest : new ActiveXObject('Microsoft.XMLHTTP');
// 		request.open("GET", ajaxUrl, true);
// 		request.send();
// 		request.onreadystatechange = function(){
// 			if(request.readyState == 4 && request.status == 200){
// 				document.querySelector('#listEmpid').innerHTML = request.responseText;
// 				$('#listEmpid').selectpicker('refresh'); // Refresca correctamente
// 			}
// 		}
// 	}
// }

function fntEmpresaUsuario(selectId = 'listEmpid'){
	if(document.querySelector(`#${selectId}`)){
		document.querySelector(`#${selectId}`).innerHTML = ''; // Limpia opciones anteriores
		let ajaxUrl = base_url+'/Empresas/getSelectEmpresas';
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest : new ActiveXObject('Microsoft.XMLHTTP');
		request.open("GET", ajaxUrl, true);
		request.send();
		request.onreadystatechange = function(){
			if(request.readyState == 4 && request.status == 200){
				document.querySelector(`#${selectId}`).innerHTML = request.responseText;
				$(`#${selectId}`).selectpicker('refresh'); // Refresca correctamente
			}
		}
	}
}



function cargarSelectEmpresas(idEmpresa = "", idUsuario = "", callback = null) {
    let request = new XMLHttpRequest();
    let ajaxUrl = base_url + '/Empresas/getSelectEmpresas';
    request.open("GET", ajaxUrl, true);
    request.send();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            if (request.status == 200) {
                let selectEmpresa = document.querySelector('#listEmpresa');
                selectEmpresa.innerHTML = request.responseText;
                console.log("Empresas cargadas: ", request.responseText); // <-- AQUI LOG

				$('#listEmpresa').selectpicker('refresh');

                if (idEmpresa !== "") {
                    $('#listEmpresa').val(idEmpresa);
                    $('#listEmpresa').selectpicker('refresh');
                }

                let selectUsuario = document.querySelector('#listUsuario');
                selectUsuario.innerHTML = '<option value="">Seleccionar Usuario</option>';
                $('#listUsuario').selectpicker('refresh');

                selectEmpresa.onchange = function () {
                    document.querySelector('.SelectUsuario').classList.remove("notBlock");
                    let idemp = this.value;
                    if (idemp != "") {
                        let requestUsuarios = new XMLHttpRequest();
                        let ajaxUrlUsu = base_url + '/Ec/getSelectUsuarios/' + idemp;
                        requestUsuarios.open("GET", ajaxUrlUsu, true);
                        requestUsuarios.send();
                        requestUsuarios.onreadystatechange = function () {
                            if (requestUsuarios.readyState == 4 && requestUsuarios.status == 200) {
                                let defaultOption = '<option value="">Seleccionar Usuario</option>';
                                selectUsuario.innerHTML = defaultOption + requestUsuarios.responseText;
                                $('#listUsuario').selectpicker('refresh');

                                if (idUsuario !== "") {
                                    $('#listUsuario').val(idUsuario);
                                    $('#listUsuario').selectpicker('refresh');
                                }
                            }
                        }
                    } else {
                        selectUsuario.innerHTML = '<option value="">Seleccionar Usuario</option>';
                        $('#listUsuario').selectpicker('refresh');
                    }
                };

                if (idEmpresa !== "") {
                    selectEmpresa.dispatchEvent(new Event('change'));
                }

                if (callback) {
                    callback();
                }
            } else {
                console.error("Error al cargar empresas: " + request.status);
                swal("Error", "No se pudo cargar las empresas.", "error");
            }
        }
    }
}



function cargarSelectEmpresasEditar(idEmpresa = "", idUsuario = "") {
    let request = new XMLHttpRequest();
    let ajaxUrl = base_url + '/Empresas/getSelectEmpresas';
    request.open("GET", ajaxUrl, true);
    request.send();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            let selectEmpresa = document.querySelector('#listEmpresaEd');
            selectEmpresa.innerHTML = request.responseText;
            $('#listEmpresaEd').selectpicker('render');

            if (idEmpresa !== "") {
                $('#listEmpresaEd').val(idEmpresa);
                $('#listEmpresaEd').selectpicker('refresh');
            }

            let selectUsuario = document.querySelector('#listUsuarioEd');
            selectUsuario.innerHTML = '<option value="">Seleccionar Usuario</option>';
            $('#listUsuarioEd').selectpicker('refresh');

            selectEmpresa.onchange = function () {
                let idemp = this.value;
                if (idemp != "") {
                    let requestUsuarios = new XMLHttpRequest();
                    let ajaxUrlUsu = base_url + '/Ec/getSelectUsuarios/' + idemp;
                    requestUsuarios.open("GET", ajaxUrlUsu, true);
                    requestUsuarios.send();
                    requestUsuarios.onreadystatechange = function () {
                        if (requestUsuarios.readyState == 4 && requestUsuarios.status == 200) {
                            selectUsuario.innerHTML = '<option value="">Seleccionar Usuario</option>' + requestUsuarios.responseText;
                            $('#listUsuarioEd').selectpicker('refresh');

                            if (idUsuario !== "") {
                                $('#listUsuarioEd').val(idUsuario);
                                $('#listUsuarioEd').selectpicker('refresh');
                            }
                        }
                    }
                } else {
                    selectUsuario.innerHTML = '<option value="">Seleccionar Usuario</option>';
                    $('#listUsuarioEd').selectpicker('refresh');
                }
            };

            // Dispara evento para cargar usuarios
            if (idEmpresa !== "") {
                selectEmpresa.dispatchEvent(new Event('change'));
            }
        }
    }
}

function fntDelRegistro(idarticulo){
	swal({
		title: "Ocultar Registro",
		text: "¿Realmente quiere ocultar el registro?",
		type: "warning",
		showCancelButton: true,
		confirmButtonText: "Si, ocultar!",
		cancelButtonText: "No, cancelar!",
		closeOnConfirm: false,
		closeOnCancel: true,
	}, function(isConfirm){
		if (isConfirm){
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Ec/delRegistro';
			let strData = "idarticulo="+idarticulo;
			request.open("POST",ajaxUrl,true);
			request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
			request.send(strData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status){
						swal("Eliminar", objData.msg , "success");
						tableInventario.ajax.reload();
					}else{
						swal("Atencion", objData.msg , "error");
					}
				}
			}
		}
	});
}