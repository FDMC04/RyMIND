let tableContactos;
tableContactos = $('#tableContactos').dataTable({
    "aProcessing":true,
    "aServerSide":true,
    "language":{
        "url":"//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
    },
    "ajax":{
        "url":" "+base_url+"/Contactos/getContactos",
        "dataSrc":""
     },
     "columns":[
         {"data":"id"},
         {"data":"nombre"},
         {"data":"email"},
         {"data":"fecha"},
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

function fntViewInfo(id){
	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	let ajaxUrl = base_url+'/Contactos/getMensaje/'+id;
	request.open("GET",ajaxUrl,true);
	request.send();
	request.onreadystatechange = function(){
		if(request.readyState == 4 && request.status == 200)
		{
			let objData = JSON.parse(request.responseText);
			if(objData.status)
			{
                let objMensaje = objData.data;
                document.querySelector('#celId').innerHTML = objMensaje.id;
				document.querySelector('#celNombre').innerHTML = objMensaje.nombre;
				document.querySelector('#celEmail').innerHTML = objMensaje.email;
				document.querySelector('#celFecha').innerHTML = objMensaje.fecha;
				document.querySelector('#celMensaje').innerHTML = objMensaje.mensaje;
                $('#modalViewMensaje').modal('show');
			}else{
				swal("Error", objData.msg, "error");
			}
		}
	}
}