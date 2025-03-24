$(".js-select2").each(function(){
	$(this).select2({
		minimumResultsForSearch: 20,
		dropdownParent: $(this).next('.dropDownSelect2')
	});
});


$('.parallax100').parallax100();


$('.gallery-lb').each(function() { // the containers for all your galleries
	$(this).magnificPopup({
        delegate: 'a', // the selector for gallery item
        type: 'image',
        gallery: {
        	enabled:true
        },
        mainClass: 'mfp-fade'
    });
});


$('.js-addwish-b2').on('click', function(e){
	e.preventDefault();
});

$('.js-addwish-b2').each(function(){
	var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
	$(this).on('click', function(){
		swal(nameProduct, "El producto se agrego al carito", "success");

		// $(this).addClass('js-addedwish-b2');
		// $(this).off('click');
	});
});

$('.js-addwish-detail').each(function(){
	var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();

	$(this).on('click', function(){
		swal(nameProduct, "is added to wishlist !", "success");

		$(this).addClass('js-addedwish-detail');
		$(this).off('click');
	});
});

/*---------------------------------------------*/

// $(document).ready(function(){

//     $('.btn-num-product-up').click(function(e){
//         e.preventDefault();
//         let input = $('#cant-product');
//         let currentVal = parseInt(input.val());
//         let step = parseInt(input.attr('data-step')); // Leer si es 50 o 1
//         input.val(currentVal + step);
//     });

//     $('.btn-num-product-down').click(function(e){
//         e.preventDefault();
//         let input = $('#cant-product');
//         let currentVal = parseInt(input.val());
//         let step = parseInt(input.attr('data-step')); // Leer si es 50 o 1
//         let min = parseInt(input.attr('min'));

//         if(currentVal > min){
//             input.val(currentVal - step);
//         }
//     });

// });




$('.js-addcart-detail').each(function(){
	var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
	$(this).on('click', function(){
		let id  = this.getAttribute('id');
		let cant = 1;
		if(document.querySelector('#cant-product')){
		cant = document.querySelector('#cant-product').value;
		}
		if(this.getAttribute('pr')){
			cant = this.getAttribute('pr');
		}
		if(isNaN(cant) || cant < 1){
			swal("","La cantidad debe ser mayor o igual que 1","error");
			return;
		}
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/addCarrito';
		let formData = new FormData();
		formData.append('id',id);
		formData.append('cant',cant);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					document.querySelector("#productosCarrito").innerHTML = objData.htmlCarrito;
					// document.querySelectorAll(".cantCarrito")[0].setAttribute("data-notify",objData.cantCarrito);
					// document.querySelectorAll(".cantCarrito")[1].setAttribute("data-notify",objData.cantCarrito);
					const cants = document.querySelectorAll(".cantCarrito");
					cants.forEach(element => {
						element.setAttribute("data-notify",objData.cantCarrito)
					});
					swal(nameProduct, "El producto se agrego al carito", "success");
				}else{
					swal("",objData.msg,"error");
				}
			}
			return false;
		}
	});
});


$('.js-pscroll').each(function(){
	$(this).css('position','relative');
	$(this).css('overflow','hidden');
	var ps = new PerfectScrollbar(this, {
		wheelSpeed: 1,
		scrollingThreshold: 1000,
		wheelPropagation: false,
	});

	$(window).on('resize', function(){
		ps.update();
	})
});

/*==================================================================
[ +/- num product ]*/
// $('.btn-num-product-down').on('click', function(e){
// 	e.preventDefault();
// 	let numProduct = Number($(this).next().val());
// 	let idpr = this.getAttribute('idpr');
// 	if(numProduct > 1) $(this).next().val(numProduct - 1);
// 	let cant = $(this).next().val();
// 	if(idpr != null){
// 		fntUpdateCant(idpr,cant);
// 	}
// });

// $('.btn-num-product-up').on('click', function(){
// 	let numProduct = Number($(this).prev().val());
// 	let idpr = this.getAttribute('idpr');
// 	$(this).prev().val(numProduct + 1);
// 	let cant = $(this).prev().val();
// 	if(idpr != null){
// 		fntUpdateCant(idpr,cant);
// 	}
// });

$('.btn-num-product-down').on('click', function(e){
	e.preventDefault();
	let input = $(this).next();
	let numProduct = Number(input.val());
	let idpr = this.getAttribute('idpr');
	let step = (numProduct >= 50) ? 50 : 1;
	let min = parseInt(input.attr('min'));

	if(numProduct > min){
		let newVal = numProduct - step;
		if(newVal < min){
			newVal = min;
		}
		input.val(newVal);
	}

	let cant = input.val();
	if(idpr != null){
		fntUpdateCant(idpr, cant);
	}
});

$('.btn-num-product-up').on('click', function(e){
	e.preventDefault();
	let input = $(this).prev();
	let numProduct = Number(input.val());
	let idpr = this.getAttribute('idpr');
	let step = (numProduct >= 50) ? 50 : 1;
	let max = parseInt(input.attr('max'));

	let newVal = numProduct + step;
	if(newVal > max){
		newVal = max;
	}
	input.val(newVal);

	let cant = input.val();
	if(idpr != null){
		fntUpdateCant(idpr, cant);
	}
});



// Actualizar producto
if(document.querySelector(".num-product")){
	let inputCant = document.querySelectorAll(".num-product");
	inputCant.forEach(function(inputCant) {
		inputCant.addEventListener('keyup', function(){
			let idpr = this.getAttribute('idpr');
			let cant = this.value;
			if(idpr != null){
				fntUpdateCant(idpr,cant);
			}
		})
	})
}

if(document.querySelector("#formRegister")){
	let formRegister = document.querySelector("#formRegister");
	formRegister.onsubmit = function(e){
		e.preventDefault();
		let strNombre = document.querySelector('#txtNombre').value;
		let strApellido = document.querySelector('#txtApellido').value;
		let intTelefono = document.querySelector("#txtTelefono").value;
		let strEmail = document.querySelector("#txtEmailCliente").value;

		if(strNombre == ''  || strApellido == '' || strEmail == '' || intTelefono == ''){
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
		let ajaxUrl = base_url+'/Tienda/registro';
		let formData = new FormData(formRegister);
		request.open("POST",ajaxUrl,true);
		request.send(formData);

		request.onreadystatechange = function(){
			if(request.readyState == 4 && request.status == 200)
			{
				let objData = JSON.parse(request.responseText);
				if(objData.status)
				{
					window.location.reload(false);
				}else{
					swal("Error", objData.msg, "error");
				}
			}
			divLoading.style.display = "none";
			  return false;
		}

	}
}

if(document.querySelector(".methodpago")){
	let optmetodo = document.querySelectorAll(".methodpago");
	optmetodo.forEach(function(optmetodo) {
		optmetodo.addEventListener('click', function(){
			if(this.value == "Paypal"){
				document.querySelector("#divpaypal").classList.remove("notBlock");
				document.querySelector("#divtipopago").classList.add("notBlock");
			}else{
				document.querySelector("#divpaypal").classList.add("notBlock");
				document.querySelector("#divtipopago").classList.remove("notBlock");
			}
		})
	})
}

function fntdelItem(element){
	// Option 1 = Modal
	// Option 2 = Vista Carrito
	let option = element.getAttribute("op");
	let idpr = element.getAttribute("idpr");
	if(option == 1 || option == 2){
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/delCarrito';
		let formData = new FormData();
		formData.append('id',idpr);
		formData.append('option',option);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					if(option == 1){
						document.querySelector("#productosCarrito").innerHTML = objData.htmlCarrito;
						// document.querySelector(".cantCarrito").setAttribute("data-notify",objData.cantCarrito);
						const cants = document.querySelectorAll(".cantCarrito");
						cants.forEach(element => {
							element.setAttribute("data-notify",objData.cantCarrito)
						});
					}else{
						element.parentNode.parentNode.remove();
						document.querySelector("#subTotalCompra").innerHTML = objData.subTotal;
						document.querySelector("#totalCompra").innerHTML = objData.total;
						if(document.querySelectorAll("#tblCarrito tr").length == 1){
							window.location.href = base_url;
						}
					}
					
				}else{
					swal("",objData.msg,"error");
				}
			}
			return false;
		}
	}
}

function fntUpdateCant(pro, cant){
	if(cant <= 0){
		document.querySelector("#btnComprar").classList.add("notBlock");
	}else{
		document.querySelector("#btnComprar").classList.remove("notBlock");
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/updCarrito';
		let formData = new FormData();
		formData.append('id',pro);
		formData.append('cantidad',cant);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					let colSubtotal = document.getElementsByClassName(pro)[0];
					colSubtotal.cells[4].textContent = objData.totalProducto;
					document.querySelector("#subTotalCompra").innerHTML = objData.subTotal;
					document.querySelector("#totalCompra").innerHTML = objData.total;
				}else{
					swal("",objData.msg,"error");
				}
			}
		}
	}
	return false;
}

if(document.querySelector("#txtDireccion")){
	let direccion = document.querySelector("#txtDireccion");
	direccion.addEventListener('keyup', function(){
		let dir = this.value;
		fntViewPago();
	})
}

if(document.querySelector("#txtCiudad")){
	let ciudad = document.querySelector("#txtCiudad");
	ciudad.addEventListener('keyup', function(){
		let c = this.value;
		fntViewPago();
	})
}

if(document.querySelector("#txtEstado")){
	let ciudad = document.querySelector("#txtEstado");
	ciudad.addEventListener('keyup', function(){
		let c = this.value;
		fntViewPago();
	})
}

if(document.querySelector("#txtCodPostal")){
	let ciudad = document.querySelector("#txtCodPostal");
	ciudad.addEventListener('keyup', function(){
		let c = this.value;
		fntViewPago();
	})
}

if(document.querySelector("#condiciones")){
	let opt = document.querySelector("#condiciones");
	opt.addEventListener('click', function(){
		let opcion = this.checked;
		if(opcion){
			document.querySelector('#optMetodoPago').classList.remove("notBlock");
		}else{
			document.querySelector('#optMetodoPago').classList.add("notBlock");
		}
	});
}

function fntViewPago(){
	let direccion = document.querySelector("#txtDireccion").value;
	let ciudad = document.querySelector("#txtCiudad").value;
	let estado = document.querySelector("#txtEstado").value;
	let cod = document.querySelector("#txtCodPostal").value;
	if(direccion == "" || ciudad == "" || estado == "" || cod == ""){
		document.querySelector('#divMetodoPago').classList.add("notBlock");
	}else{
		document.querySelector('#divMetodoPago').classList.remove("notBlock");
	}
}

if(document.querySelector("#btnComprar")){
	let btnPago = document.querySelector("#btnComprar");
	btnPago.addEventListener('click', function(){
		let dir = document.querySelector("#txtDireccion").value;
		let ciudad = document.querySelector("#txtCiudad").value;
		let estado = document.querySelector("#txtEstado").value;
		let cod = document.querySelector("#txtCodPostal").value;
		let inttipopago = document.querySelector("#listtipopago").value;
		if(dir == "" || ciudad == "" || estado == "" || cod == "" || inttipopago == ""){
			swal("", "Complete los datos de envio", "error");
			return;
		}else{
			divLoading.style.display = "flex";
			let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
			let ajaxUrl = base_url+'/Tienda/procesarVenta';
			let formData = new FormData();
			formData.append('direccion',dir);
			formData.append('ciudad',ciudad);
			formData.append('estado',estado);
			formData.append('cod',cod);
			formData.append('inttipopago',inttipopago);
			request.open("POST",ajaxUrl,true);
			request.send(formData);
			request.onreadystatechange = function(){
				if(request.readyState != 4) return;
				if(request.status == 200){
					let objData = JSON.parse(request.responseText);
					if(objData.status){
						window.location = base_url+"/tienda/confirmarpedido/";
					}else{
						swal("", objData.msg, "error");
					}
				}
				divLoading.style.display = "none";
				return false;
			}
		}
	},false);
}

if(document.querySelector("#frmSubs")){
	let frmSubs = document.querySelector("#frmSubs");
	frmSubs.addEventListener('submit', function(e){
		e.preventDefault();
		let nombre = document.querySelector("#nombreSubs").value;
		let email = document.querySelector("#emailSubs").value;
		if(nombre == ""){
			swal("","El nombre es obligatorio","error");
			return false;
		}
		if(!fntEmailValidate(email)){
			swal("","El correo no es valido","error");
			return false;
		}
		divLoading.style.display = "flex";
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/suscribcion';
		let formData = new FormData(frmSubs);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					swal("",objData.msg,"success");
					document.querySelector("#frmSubs").reset();
				}else{
					swal("", objData.msg, "error");
				}
			}
			divLoading.style.display = "none";
			return false;
		}
	},false);
}

if(document.querySelector("#frmContacto")){
	let frmContacto = document.querySelector("#frmContacto");
	frmContacto.addEventListener('submit', function(e){
		e.preventDefault();
		let nombre = document.querySelector("#nombreContacto").value;
		let email = document.querySelector("#emailContacto").value;
		let mensaje = document.querySelector("#mensaje").value;
		if(nombre == ""){
			swal("","El nombre es obligatorio","error");
			return false;
		}
		if(!fntEmailValidate(email)){
			swal("","El correo no es valido","error");
			return false;
		}
		if(mensaje == ""){
			swal("","El mensaje es obligatorio","error");
			return false;
		}
		divLoading.style.display = "flex";
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/contacto';
		let formData = new FormData(frmContacto);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					swal("",objData.msg,"success");
					document.querySelector("#frmContacto").reset();
				}else{
					swal("", objData.msg, "error");
				}
			}
			divLoading.style.display = "none";
			return false;
		}
	},false);
}

if(document.querySelector("#formServicio")){
	let formServicio = document.querySelector("#formServicio");
	formServicio.addEventListener('submit', function(e){
		e.preventDefault();

		let correo = document.querySelector("#txtCorreo").value;
		let direccion = document.querySelector("#txtDireccion").value;
		let email = document.querySelector("#txtInformacion").value;

		if(correo == ""){
			alert("El correo es obligatorio, favor de anotarlo");
			return false;
		}
		if(direccion == ""){
			alert("La direccion es obligatoria, favor de anotarla");
			return false;
		}
		if(email == ""){
			alert("Los datos son necesarios para la cotización, favor de anotarlos");
			return false;
		}

		divLoading.style.display = "flex";
		let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
		let ajaxUrl = base_url+'/Tienda/cotizacion';
		let formData = new FormData(formServicio);
		request.open("POST",ajaxUrl,true);
		request.send(formData);
		request.onreadystatechange = function(){
			if(request.readyState != 4) return;
			if(request.status == 200){
				let objData = JSON.parse(request.responseText);
				if(objData.status){
					document.querySelector("#formServicio").reset();
					// Redirige directamente
					window.location = base_url+'/servicios';
				}else{
					alert(objData.msg);
				}
			}
			divLoading.style.display = "none";
			return false;
		}
	},false);
}

