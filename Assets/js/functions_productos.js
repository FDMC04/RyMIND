document.write('<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>');

let tableProductos;
let rowTable = "";

$(document).on('focusin', function(e) {
    if ($(e.target).closest(".tox-dialog").length) {
        e.stopImmediatePropagation();
    }
});


window.addEventListener('load', function(){
	tableProductos = $('#tableProductos').dataTable({
		"aProcessing":true,
		"aServerSide":true,
		"language":{
			"url":"//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
		},
		"ajax":{
			"url":" "+base_url+"/Productos/getProductos",
			"dataSrc":""
 		},
 		"columns":[
 			{"data":"idproducto"},
 			{"data":"codigo"},
 			{"data":"nombre"},
 			{"data":"desc_corta"},
 			{"data":"stock"},
 			{"data":"precio"},
 			{"data":"status"},
 			{"data":"options"}
 		],
 		"columnDefs": [
 			{ 'className': "textcenter", "targets": [ 3 ] },
 			{ 'className': "textright", "targets": [ 4 ] },
 			{ 'className': "textcenter", "targets": [ 5 ] },
 		],
 		'dom': 'lBfrtip',
 		'buttons': [
 			{
 				"extend": "copyHtml5",
 				"text": "<i class='far fa-copy'></i> Copiar",
 				"titleAttr": "Copiar",
 				"className": "btn btn-secondary",
 				"exportOptions": {
 					"columns": [0,1,2,3,4,5,6]
 				}
 			},
 			{
 				"extend": "excelHtml5",
 				"text": "<i class='fas fa-file-excel'></i> Excel",
 				"titleAttr": "Exportar a Excel",
 				"className": "btn btn-success",
 				"exportOptions": {
 					"columns": [0,1,2,3,4,5,6]
 				}
 			},
 			{
 				"extend": "pdfHtml5",
 				"text": "<i class='fas fa-file-pdf'></i> PDF",
 				"titleAttr": "Exportar a PDF",
 				"className": "btn btn-danger",
 				"exportOptions": {
 					"columns": [0,1,2,3,4,5,6]
 				}
 			},
 			{
 				"extend": "csvHtml5",
 				"text": "<i class='fas fa-file-csv'></i> CSV",
 				"titleAttr": "Exportar a CSV",
 				"className": "btn btn-info",
 				"exportOptions": {
 					"columns": [0,1,2,3,4,5,6]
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

	if(document.querySelector("#formProductos"))
	{
		let formProductos = document.querySelector("#formProductos");
		formProductos.onsubmit = function(e){
			e.preventDefault();

			let strNombre = document.querySelector('#txtNombre').value;
			let intCodigo = document.querySelector('#txtCodigo').value;
			let strDesc = document.querySelector('#txtDesc').value;
			let strPrecio = document.querySelector('#txtPrecio').value;
			let intStock = document.querySelector('#txtStock').value;
			let intStatus = document.querySelector('#listStatus').value;

			if(strNombre == '' || intCodigo == '' || strDesc== '' || strPrecio == '' || intStock == '')
			{
				swal("Atención", "Todos los campos son obligatoris.", "error");
				return false;
			}

			if(intCodigo.length < 5)
			{
				swal("Atención", "El código debe ser mayor que 5 digitos.", "error");
				return false;
			}

			divLoading.style.display = "flex";
			tinyMCE.triggerSave();
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Productos/setProducto';
			let formData = new FormData(formProductos);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status)
					{
						$('#modalFormProductos').modal("hide");
						formProductos.reset();
						swal("",objData.msg,"success");
						document.querySelector("#idProducto").value = objData.idProducto;
						document.querySelector("#containerGallery").classList.remove("notBlock");
						if(rowTable == "")
						{
							tableProductos.api().ajax.reload();
						}else{
							htmlStatus = intStatus == 1 ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>';
							rowTable.cells[1].textContent = intCodigo;
							rowTable.cells[2].textContent = strNombre;
							rowTable.cells[3].textContent = strDesc;
							rowTable.cells[4].textContent = intStock;
							rowTable.cells[5].textContent = smony+strPrecio;
							rowTable.cells[6].innerHTML = htmlStatus;
							rowTable = "";
						}
					}else{
						swal("Error",objData.msg,"error");
					}
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	}

	if(document.querySelector("#formServicios"))
	{
		let formServicios = document.querySelector("#formServicios");
		formServicios.onsubmit = function(e){
			e.preventDefault();

			let strNombreSer = document.querySelector('#txtNombreSer').value;
			let intCodigoSer = document.querySelector('#txtCodigoSer').value;
			let strDescSer = document.querySelector('#txtDescSer').value;
			let intStatusSer = document.querySelector('#listStatusSer').value;

			if(strNombreSer == '' || intCodigoSer == '' || strDescSer== '')
			{
				swal("Atención", "Todos los campos son obligatoris.", "error");
				return false;
			}

			if(intCodigoSer.length < 5)
			{
				swal("Atención", "El código debe ser mayor que 5 digitos.", "error");
				return false;
			}

			divLoading.style.display = "flex";
			tinyMCE.triggerSave();
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Productos/setServicio';
			let formData = new FormData(formServicios);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status)
					{
						$('#modalFormServicios').modal("hide");
						formServicios.reset();
						swal("",objData.msg,"success");
						document.querySelector("#idServicio").value = objData.idServicio;
						document.querySelector("#containerGallerySer").classList.remove("notBlock");
						if(rowTable == "")
						{
							tableProductos.api().ajax.reload();
						}else{
							htmlStatus = intStatusSer == 1 ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>';
							rowTable.cells[1].textContent = intCodigoSer;
							rowTable.cells[2].textContent = strNombreSer;
							rowTable.cells[3].textContent = strDescSer;
							rowTable.cells[4].textContent = intStock;
							rowTable.cells[5].textContent = smony+strPrecio;
							rowTable.cells[6].innerHTML = htmlStatus;
							rowTable = "";
						}
					}else{
						swal("Error",objData.msg,"error");
					}
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	}

	if(document.querySelector(".btnAddImage")){
		let btnAddImage = document.querySelector(".btnAddImage");
		btnAddImage.onclick = function(e){
			// e.preventDefault();
			let key = Date.now();
			// alert(key);
			let newElement = document.createElement("div");
			newElement.id="div"+key;
			newElement.innerHTML = `
				<div class="prevImage"></div>
				<input type="file" name="foto" id="img${key}" class="inputUploadfile">
	      <label for="img${key}" class="btnUploadfile"><i class="fas fa-upload"></i></label>
	      <button class="btnDeleteImage notBlock" type="button" onclick="fntDelItem('#div${key}')"><i class="fas fa-trash-alt"></i></button>`;
	      document.querySelector("#containerImages").appendChild(newElement);
	      document.querySelector("#div"+key+" .btnUploadfile").click();
	      fntInputFile();
		}
	}

	if(document.querySelector(".btnAddImageSer")){
		let btnAddImageSer = document.querySelector(".btnAddImageSer");
		btnAddImageSer.onclick = function(e){
			// e.preventDefault();
			let key = Date.now();
			// alert(key);
			let newElement = document.createElement("div");
			newElement.id="div"+key;
			newElement.innerHTML = `
				<div class="prevImageSer"></div>
				<input type="file" name="fotoSer" id="img${key}" class="inputUploadfileSer">
	      <label for="img${key}" class="btnUploadfileSer"><i class="fas fa-upload"></i></label>
	      <button class="btnDeleteImageSer notBlock" type="button" onclick="fntDelItemSer('#div${key}')"><i class="fas fa-trash-alt"></i></button>`;
	      document.querySelector("#containerImagesSer").appendChild(newElement);
	      document.querySelector("#div"+key+" .btnUploadfileSer").click();
	      fntInputFileSer();
		}
	}

	fntInputFile();
	fntInputFileSer();
	fntCategorias();
}, false);


if(document.querySelector('#txtCodigo')){
	let inputCodigo = document.querySelector('#txtCodigo');
	inputCodigo.onkeyup = function(){
		if(inputCodigo.value.length >=5)
		{
			document.querySelector('#divBarCode').classList.remove("notBlock");
			fntBarcode();
		}else{
			document.querySelector('#divBarCode').classList.add("notBlock");
		}
	};
}

if(document.querySelector('#txtCodigoSer')){
	let inputCodigo = document.querySelector('#txtCodigoSer');
	inputCodigo.onkeyup = function(){
		if(inputCodigo.value.length >=5)
		{
			document.querySelector('#divBarCodeSer').classList.remove("notBlock");
			fntBarcodeSer();
		}else{
			document.querySelector('#divBarCodeSer').classList.add("notBlock");
		}
	};
}



tinymce.init({
  selector: '#txtDescripcion',
  width: "100%",
  height: 400,
  statusbar: true,
  plugins: [
    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'print', 'preview', 'hr',
    'anchor', 'pagebreak', 'searchreplace', 'visualblocks', 'visualchars', 'code', 'fullscreen',
    'save', 'insertdatetime', 'media', 'contextmenu', 'directionality', 'nonbreaking', 'emoticons', 'template', 'paste', 'table', 'help', 'wordcount', 'textcolor'
  ],
  toolbar: 'language insertfile undo redo  | styleselect | blocks | ' +
  'bold italic backcolor | alignleft aligncenter ' +
  'alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons ' +
  'removeformat | help',
  content_langs:[
  	{ title: 'Spanish', code: 'es' },
  ],
  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
});


tinymce.init({
	selector: '#txtDescripcionSer',
	width: "100%",
	height: 400,
	statusbar: true,
	plugins: [
	  'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'print', 'preview', 'hr',
	  'anchor', 'pagebreak', 'searchreplace', 'visualblocks', 'visualchars', 'code', 'fullscreen',
	  'save', 'insertdatetime', 'media', 'contextmenu', 'directionality', 'nonbreaking', 'emoticons', 'template', 'paste', 'table', 'help', 'wordcount', 'textcolor'
	],
	toolbar: 'language insertfile undo redo  | styleselect | blocks | ' +
	'bold italic backcolor | alignleft aligncenter ' +
	'alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons ' +
	'removeformat | help',
	content_langs:[
		{ title: 'Spanish', code: 'es' },
	],
	content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
  });


function fntInputFile(){
	let inputUploadfile = document.querySelectorAll(".inputUploadfile");
	inputUploadfile.forEach(function(inputUploadfile){
		inputUploadfile.addEventListener('change', function(){
			let idProducto = document.querySelector("#idProducto").value;
			let parentId = this.parentNode.getAttribute("id");
			let idFile = this.getAttribute("id");
			let uploadFoto = document.querySelector("#"+idFile).value;
			let fileimg = document.querySelector("#"+idFile).files;
			let prevImg = document.querySelector("#"+parentId+" .prevImage");
			let nav = window.URL || window.webkitURL;
			if(uploadFoto != '')
			{
				let type = fileimg[0].type;
				let name = fileimg[0].name;
				if(type != 'image/jpeg' && type != 'image/jpg' && type != 'image/png'){
					prevImg.innerHTML = "Archivo no valido";
					uploadFoto.value = "";
					return false;
				}else{
					let objeto_url = nav.createObjectURL(this.files[0]);
					prevImg.innerHTML = `<img class="loading" src="${base_url}/Assets/images/loading.svg">` ;
					
					let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
					let ajaxUrl = base_url+'/Productos/setImage';
					let formData = new FormData();				
					formData.append('idproducto',idProducto);
					formData.append("foto", this.files[0]);
					request.open("POST",ajaxUrl,true);
					request.send(formData);
					request.onreadystatechange = function(){
						if(request.readyState != 4) return;
						if(request.status == 200){
							let objData = JSON.parse(request.responseText);
							if(objData.status){
							prevImg.innerHTML = `<img src="${objeto_url}">`;
							document.querySelector("#"+parentId+" .btnDeleteImage").setAttribute("imgname",objData.imgname);
							document.querySelector("#"+parentId+" .btnUploadfile").classList.add("notBlock");
							document.querySelector("#"+parentId+" .btnDeleteImage").classList.remove("notBlock");
						}else{
							swal("Error", objData.msg, "error");
						}
						}
					}
				}
			}
		});
	});
}

function fntInputFileSer(){
	let inputUploadfileSer = document.querySelectorAll(".inputUploadfileSer");
	inputUploadfileSer.forEach(function(inputUploadfileSer){
		inputUploadfileSer.addEventListener('change', function(){
			let idServicio = document.querySelector("#idServicio").value;
			let parentIdSer = this.parentNode.getAttribute("id");
			let idFileSer = this.getAttribute("id");
			let uploadFotoSer = document.querySelector("#"+idFileSer).value;
			let fileimgSer = document.querySelector("#"+idFileSer).files;
			let prevImgSer = document.querySelector("#"+parentIdSer+" .prevImageSer");
			let nav = window.URL || window.webkitURL;
			if(uploadFotoSer != '')
			{
				let type = fileimgSer[0].type;
				let name = fileimgSer[0].name;
				if(type != 'image/jpeg' && type != 'image/jpg' && type != 'image/png'){
					prevImgSer.innerHTML = "Archivo no valido";
					uploadFotoSer.value = "";
					return false;
				}else{
					let objeto_url = nav.createObjectURL(this.files[0]);
					prevImgSer.innerHTML = `<img class="loading" src="${base_url}/Assets/images/loading.svg">` ;
					
					let requestSer = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
					let ajaxUrlSer = base_url+'/Productos/setImage';
					let formDataSer = new FormData();				
					formDataSer.append('idServicio',idServicio);
					formDataSer.append("fotoSer", this.files[0]);
					requestSer.open("POST",ajaxUrlSer,true);
					requestSer.send(formDataSer);
					requestSer.onreadystatechange = function(){
						if(requestSer.readyState != 4) return;
						if(requestSer.status == 200){
							let objDataSer = JSON.parse(requestSer.responseText);
							if(objDataSer.status){
							prevImgSer.innerHTML = `<img src="${objeto_url}">`;
							document.querySelector("#"+parentIdSer+" .btnDeleteImageSer").setAttribute("imgnameSer",objDataSer.imgname);
							document.querySelector("#"+parentIdSer+" .btnUploadfileSer").classList.add("notBlock");
							document.querySelector("#"+parentIdSer+" .btnDeleteImageSer").classList.remove("notBlock");
						}else{
							swal("Error", objDataSer.msg, "error");
						}
						}
					}
				}
			}
		});
	});
}

function fntDelItemSer(element){
	let nameImg = document.querySelector(element+' .btnDeleteImageSer').getAttribute("imgnameSer");
	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	let ajaxUrl = base_url+'/Productos/delFile';
	let idServicio = document.querySelector("#idServicio").value;
	let formData = new FormData();
	formData.append('idproducto', idServicio);
	formData.append("file",nameImg);
	request.open("POST",ajaxUrl,true);
	request.send(formData);
	request.onreadystatechange = function(){
		if(request.readyState != 4) return;
		if(request.status == 200){
			let objData = JSON.parse(request.responseText);
			if(objData.status)
			{
				let itemRemove = document.querySelector(element);
				itemRemove.parentNode.removeChild(itemRemove);
			}else{
				swal("",objData.msg,"error");
			}
		}
	}
}

function fntDelItem(element){
	let nameImg = document.querySelector(element+' .btnDeleteImage').getAttribute("imgname");
	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	let ajaxUrl = base_url+'/Productos/delFile';
	let idProducto = document.querySelector("#idProducto").value;
	let formData = new FormData();
	formData.append('idproducto', idProducto);
	formData.append("file",nameImg);
	request.open("POST",ajaxUrl,true);
	request.send(formData);
	request.onreadystatechange = function(){
		if(request.readyState != 4) return;
		if(request.status == 200){
			let objData = JSON.parse(request.responseText);
			if(objData.status)
			{
				let itemRemove = document.querySelector(element);
				itemRemove.parentNode.removeChild(itemRemove);
			}else{
				swal("",objData.msg,"error");
			}
		}
	}
}


function fntViewInfo(idproducto,categoria){
	let idcat = categoria;
	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	let ajaxUrl = base_url+'/Productos/getProducto/'+idproducto;
	request.open("GET",ajaxUrl,true);
	request.send();
	request.onreadystatechange = function(){
		if(request.readyState == 4 && request.status == 200)
		{
			let objData = JSON.parse(request.responseText);
			if(objData.status)
			{
				let htmlImage = "";
				let objProducto = objData.data;
				if(idcat != 7){
					let estadoProducto = objProducto.status == 1 ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>';
					document.querySelector('#celCodigo').innerHTML = objProducto.codigo;
					document.querySelector('#celNombre').innerHTML = objProducto.nombre;
					document.querySelector('#celPrecio').innerHTML = objProducto.precio;
					document.querySelector('#celDesc').innerHTML = objProducto.desc_corta;
					document.querySelector('#celStock').innerHTML = objProducto.stock;
					document.querySelector('#celCategoria').innerHTML = objProducto.categoria;
					document.querySelector('#celStatus').innerHTML = estadoProducto;
					document.querySelector('#celDescripcion').innerHTML = objProducto.descripcion;
					if(objProducto.images.length > 0)
					{
						let objProductos = objProducto.images;
						for(let p = 0; p < objProductos.length; p++)
						{
							htmlImage += `<img src="${objProductos[p].url_image}"></img>`;
						}
					}
					document.querySelector("#celFotos").innerHTML = htmlImage;
					
					$('#modalViewProducto').modal('show');
				}
				if(idcat == 7){
					let estadoProducto = objProducto.status == 1 ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>';
					document.querySelector('#celCodigoSer').innerHTML = objProducto.codigo;
					document.querySelector('#celNombreSer').innerHTML = objProducto.nombre;
					document.querySelector('#celDescSer').innerHTML = objProducto.desc_corta;
					document.querySelector('#celCategoriaSer').innerHTML = objProducto.categoria;
					document.querySelector('#celStatusSer').innerHTML = estadoProducto;
					document.querySelector('#celDescripcionSer').innerHTML = objProducto.descripcion;
					if(objProducto.images.length > 0)
					{
						let objProductos = objProducto.images;
						for(let p = 0; p < objProductos.length; p++)
						{
							htmlImage += `<img width="200px" height="200px" src="${objProductos[p].url_image}"></img>`;
						}
					}
					document.querySelector("#celFotosSer").innerHTML = htmlImage;
					
					$('#modalViewServicio').modal('show');
				}
			}else{
				swal("Error", objData.msg, "error");
			}
		}
	}
}

function fntEditInfo(element, idproducto, categoria){
	let idcatego = categoria;
	rowTable = element.parentNode.parentNode.parentNode;
	if(idcatego != 7){
		document.querySelector("#titleModal").innerHTML = "Actualizar el Producto";
	}else{
		document.querySelector("#titleModal").innerHTML = "Actualizar el Servicio";
	}
	document.querySelector(".modal-header").classList.replace("headerRegister", "headerUpdate");
	document.querySelector("#btnActionForm").classList.replace("btn-primary", "btn-info");
	document.querySelector("#btnText").innerHTML = "Actualizar";

	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	let ajaxUrl = base_url+'/Productos/getProducto/'+idproducto;
	request.open("GET",ajaxUrl,true);
	request.send();
	request.onreadystatechange = function(){
		if(request.readyState == 4 && request.status == 200)
		{
			let objData = JSON.parse(request.responseText);
			if(objData.status)
			{
				let htmlImage = "";
				let objProducto = objData.data;
				if(idcatego != 7){
					document.querySelector("#idProducto").value = objProducto.idproducto;
					document.querySelector("#txtNombre").value = objProducto.nombre;
					document.querySelector("#txtDesc").value = objProducto.desc_corta;
					document.querySelector("#txtDescripcion").value = objProducto.descripcion;
					document.querySelector("#txtCodigo").value = objProducto.codigo;
					document.querySelector("#txtPrecio").value = objProducto.precio;
					document.querySelector("#txtStock").value = objProducto.stock;
					document.querySelector("#listCategoria").value = objProducto.categoriaid;
					document.querySelector("#listStatus").value = objProducto.status;

					tinymce.activeEditor.setContent(objProducto.descripcion);
					$('#listCategoria').selectpicker('render');
					$('#listStatus').selectpicker('render');
					fntBarcode();


					if(objProducto.images.length > 0){
						let objProductos = objProducto.images;
						for(let p = 0; p < objProductos.length; p++){
							let key = Date.now()+p;
							htmlImage += `<div id="div${key}"><div class="prevImage"><img src="${objProductos[p].url_image}"></img></div><button type="button" class="btnDeleteImage" onclick="fntDelItem('#div${key}')" imgname="${objProductos[p].img}"><i class="fas fa-trash-alt"></i></button></div>`;
						}
					}
					document.querySelector("#containerImages").innerHTML = htmlImage;

					document.querySelector("#divBarCode").classList.remove("notBlock");

					$('#modalFormProductos').modal('show');
				}
				if(idcatego == 7){
					document.querySelector("#idServicio").value = objProducto.idproducto;
					document.querySelector("#txtNombreSer").value = objProducto.nombre;
					document.querySelector("#txtDescSer").value = objProducto.desc_corta;
					document.querySelector("#txtDescripcionSer").value = objProducto.descripcion;
					document.querySelector("#txtCodigoSer").value = objProducto.codigo;
					// document.querySelector("#listCategoriaSer").value = objProducto.categoriaid;
					document.querySelector("#listStatusSer").value = objProducto.status;

					tinymce.activeEditor.setContent(objProducto.descripcion);
					// $('#listCategoriaSer').selectpicker('render');
					$('#listStatusSer').selectpicker('render');
					fntBarcodeSer();


					if(objProducto.images.length > 0){
						let objProductos = objProducto.images;
						for(let p = 0; p < objProductos.length; p++){
							let key = Date.now()+p;
							htmlImage += `<div id="div${key}"><div class="prevImageSer"><img src="${objProductos[p].url_image}"></img></div><button type="button" class="btnDeleteImageSer" onclick="fntDelItemSer('#div${key}')" imgnameSer="${objProductos[p].img}"><i class="fas fa-trash-alt"></i></button></div>`;
						}
					}
					document.querySelector("#containerImagesSer").innerHTML = htmlImage;

					document.querySelector("#divBarCodeSer").classList.remove("notBlock");

					$('#modalFormServicios').modal('show');
				}
			}else{
				swal("Error", objData.msg, "error");
			}
		}
	}

}

function fntDelInfo(idproducto, categoria){
	let categoriaid = categoria;
	let texto = "";
	let titulo = "";
	if(categoriaid != 7){
		titulo = "Eliminar Producto";
		texto = "¿Realmente quiere eliminar el Producto?";
	}else{
		titulo = "Eliminar Servicio";
		texto = "¿Realmente quiere eliminar el Servicio?";
	}
	swal({
		title: titulo,
		text: texto,
		type: "warning",
		showCancelButton: true,
		confirmButtonText: "Si, eliminar!",
		cancelButtonText: "No, cancelar!",
		closeOnConfirm: false,
		closeOnCancel: true,
	}, function(isConfirm){
		if (isConfirm){
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Productos/delProducto';
			let strData = "idProducto="+idproducto;
			request.open("POST",ajaxUrl,true);
			request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
			request.send(strData);
			request.onreadystatechange = function(){
				if(request.readyState == 4 && request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status){
						swal("Eliminar", objData.msg , "success");
						tableProductos.api().ajax.reload();
					}else{
						swal("Atencion", objData.msg , "error");
					}
				}
			}
		}
	});
}
function fntCategorias(){
	if(document.querySelector("#listCategoria"))
	{
		let ajaxUrl = base_url+'/Categorias/getSelectCategorias';
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		request.open("GET",ajaxUrl,true);
		request.send();
		request.onreadystatechange = function(){
			if(request.readyState == 4 && request.status == 200)
			{
				document.querySelector("#listCategoria").innerHTML = request.responseText;
				$('#listCategoria').selectpicker('render');
			}
		}
	}
	// if(document.querySelector("#listCategoriaSer"))
	// {
	// 	let ajaxUrl = base_url+'/Categorias/getSelectCategorias';
	// 	let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
	// 	request.open("GET",ajaxUrl,true);
	// 	request.send();
	// 	request.onreadystatechange = function(){
	// 		if(request.readyState == 4 && request.status == 200)
	// 		{
	// 			document.querySelector("#listCategoriaSer").innerHTML = request.responseText;
	// 			$('#listCategoriaSer').selectpicker('render');
	// 		}
	// 	}
	// }
}

function fntBarcode(){
	let codigo = document.querySelector("#txtCodigo").value;
	JsBarcode("#barcode", codigo);
}

function fntBarcodeSer(){
	let codigo = document.querySelector("#txtCodigoSer").value;
	JsBarcode("#barcode", codigo);
}

function fntPrintBarcode(area){
	let elementArea = document.querySelector(area);
	let vprint = window.open(' ', 'popimpr', 'height=400,width=600');
	vprint.document.write(elementArea.innerHTML );
	vprint.document.close();
	vprint.print();
	vprint.close();
}


function openModal(){
	rowTable = "";
	// document.querySelector('#prevPhotoBack').classList.add("prevPhotoBack");
	document.querySelector('#idProducto').value="";
	document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
	document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
	document.querySelector('#btnText').innerHTML = "Guardar";
	document.querySelector('#titleModal').innerHTML = "Nuevo Producto";
	document.querySelector('#formProductos').reset()

	document.querySelector("#divBarCode").classList.add("notBlock");
	document.querySelector("#containerGallery").classList.add("notBlock");
	document.querySelector("#containerImages").innerHTML = "";
	$('#modalFormProductos').modal('show');
}

function openModalSer(){
	rowTable = "";
	document.querySelector('#idServicio').value="";
	document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
	document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
	document.querySelector('#btnText').innerHTML = "Guardar";
	document.querySelector('#titleModal').innerHTML = "Nuevo Servicio";
	document.querySelector('#formServicios').reset()

	document.querySelector("#divBarCodeSer").classList.add("notBlock");
	document.querySelector("#containerGallerySer").classList.add("notBlock");
	document.querySelector("#containerImagesSer").innerHTML = "";
	$('#modalFormServicios').modal('show');
}
