let tableCotizaciones;
let rowTable = "";
tableCotizaciones = $('#tableCotizaciones').dataTable({
    "aProcessing":true,
    "aServerSide":true,
    "language":{
        "url":"//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
    },
    "ajax":{
        "url":" "+base_url+"/Cotizaciones/getCotizaciones",
        "dataSrc":""
     },
     "columns":[
         {"data":"id"},
         {"data":"servicio"},
         {"data":"correo"},
         {"data":"direccion"},
         {"data":"info"},
         {"data":"fecha"},
         {"data":"status"},
         {"data":"options"}
     ],
     "columnDefs": [
         { 'className': "textcenter", "targets": [ 0 ] }
     ],
     'dom': 'lBfrtip',
     'buttons': [
         {
             "extend": "copyHtml5",
             "text": "<i class='far fa-copy'></i> Copiar",
             "titleAttr": "Copiar",
             "className": "btn btn-secondary",
             "exportOptions": {
                 "columns": [0,1,2,3]
             }
         },
         {
             "extend": "excelHtml5",
             "text": "<i class='fas fa-file-excel'></i> Excel",
             "titleAttr": "Exportar a Excel",
             "className": "btn btn-success",
             "exportOptions": {
                 "columns": [0,1,2,3]
             }
         },
         {
             "extend": "pdfHtml5",
             "text": "<i class='fas fa-file-pdf'></i> PDF",
             "titleAttr": "Exportar a PDF",
             "className": "btn btn-danger",
             "exportOptions": {
                 "columns": [0,1,2,3]
             }
         },
         {
             "extend": "csvHtml5",
             "text": "<i class='fas fa-file-csv'></i> CSV",
             "titleAttr": "Exportar a CSV",
             "className": "btn btn-info",
             "exportOptions": {
                 "columns": [0,1,2,3]
             }
         }

     ],
     "resonsieve":"true",
     "bDestroy":"true",
     "iDisplayLength":10,
     "order":[[0,"desc"]], 
     "initComplete":function(){
     }
});

function fntEditInfo(element,id){
    rowTable = element.parentNode.parentNode.parentNode;
	swal({
		title: "Actualizar Estado",
		text: "¿Quieres cambiar el estado de la cotización?",
		type: "warning",
		showCancelButton: true,
		confirmButtonText: "Cotizado",
		cancelButtonText: "No, cancelar!",
		closeOnConfirm: false,
		closeOnCancel: true,
	}, function(isConfirm){
		if (isConfirm){
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Cotizaciones/updateCotizacion';
			let strData = "id="+id;
			request.open("POST",ajaxUrl,true);
			request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
			request.send(strData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status){
						swal("Actualizar", objData.msg , "success");
						// tableCotizaciones.api().ajax.reload();
						htmlStatus = '<span class="badge badge-primary">Cotizado</span>';
						rowTable.cells[6].innerHTML = htmlStatus;
					}else{
						swal("Atencion", objData.msg , "error");
					}
				}
			}
		}
	});
}

function fntDelInfo(id){
	swal({
		title: "Eliminar Cotización",
		text: "¿Realmente quiere eliminar la Cotización?",
		type: "warning",
		showCancelButton: true,
		confirmButtonText: "Si, eliminar!",
		cancelButtonText: "No, cancelar!",
		closeOnConfirm: false,
		closeOnCancel: true,
	}, function(isConfirm){
		if (isConfirm){
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Cotizaciones/delCotizacion';
			let strData = "id="+id;
			request.open("POST",ajaxUrl,true);
			request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
			request.send(strData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status){
						swal("Eliminar", objData.msg , "success");
						tableCotizaciones.api().ajax.reload();
					}else{
						swal("Atencion", objData.msg , "error");
					}
				}
			}
		}
	});
}