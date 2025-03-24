<?php
	class Ec extends Controllers{

		public function __construct()
		{
			// sessionStart();
			parent::__construct();
			session_start();
			// session_regenerate_id(true);
			if(empty($_SESSION['login']))
			{
				header('location: '.base_url().'/login');
			}
			getPermisos(MESTADOCUENTA);
		}

		public function Ec()
		{
			if(empty($_SESSION['permisosMod']['r'])){
				header("Location: " . base_url(). '/dashboard');
			}
			$data['page_tag'] = "Ec";
			$data['page_title'] = "Estado De Cuenta <small>Tienda Virtual</small>";
			$data['page_name'] = "ec";
			$data['page_functions_js'] = "functions_ec.js";
			$this->views->getView($this,"ec",$data);
		}
		
		
		public function getArticulos($selectEmp)
		{
			if($_SESSION['permisosMod']['r'])
			{
				// Condición para TODOS
				if($selectEmp == "all"){
					$arrData = $this->model->selectAllArticulos();
				} else {
					$arrData = $this->model->selectArticulos($selectEmp);
				}

				if(!empty($arrData)){
					for($i=0; $i < count($arrData); $i++){
						// Convertir status a etiquetas
						if($arrData[$i]['status'] == 1){
							$arrData[$i]['status'] = '<span class="badge badge-warning">SIN ORDEN</span>';
						}else if($arrData[$i]['status'] == 2){
							$arrData[$i]['status'] = '<span class="badge badge-primary">FALTA FACTURAR</span>';
						}else{
							$arrData[$i]['status'] = '<span class="badge badge-success">FACTURADO</span>';
						}
						$btnEdit = '';
						$btnDelete = '';
						if($_SESSION['permisosMod']['u']){
							$btnEdit = '<button class="btn btn-primary btn-sm btnEditRegistro" onClick="fntEditRegistro(this,'.$arrData[$i]['idarticulo'].')" title="Editar registro"><i class="fa-solid fa-pencil"></i></button>';
						}
						if($_SESSION['permisosMod']['d']){
							$btnDelete = '<button class="btn btn-danger btn-sm btnDelRegistro" onClick="fntDelRegistro('.$arrData[$i]['idarticulo']. ')" title="Ocultar Registro"><i class="fa-solid fa-eye-slash"></i></i></button> ';
						}
						$arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '. $btnDelete.'</div>';
					}
				} 
				// 🚩 Si no hay datos, NO envíes fila vacía
				// DataTables ya mostrará "No hay registros disponibles"
				echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
			}
			die();
		}


		public function getEc($idart){
            if($_SESSION['permisosMod']['r'])
            {
				$idarticulo = intval(strClean($idart));
				if($idarticulo > 0){
					$arrData = $this->model->selectEc($idarticulo);
					if(empty($arrData)){
                        $arrResponse = array('status' => false, 'msg' => 'Datos no encontrados.');
                    }else{
                        $arrResponse = array('status' => true, 'data' => $arrData);
                    }
                    echo json_encode($arrResponse,JSON_UNESCAPED_UNICODE);
				}
			}
            die();
		}
		
		public function getSelectUsuarios($idemp){
            $htmlOptions = "";
            $arrData = $this->model->selectUsuariosEmp($idemp);
            if(count($arrData) > 0){
                for ($i = 0; $i < count($arrData); $i++){
                    if($arrData[$i]['status'] == 1){
                        $htmlOptions .= '<option value="'.$arrData[$i]['idusuario'].'">'.$arrData[$i]['nombreusuario'].'</option>';
                    }
                }
            }
            echo $htmlOptions;
            die();
		}

		public function setRegistro(){
			// dep($_POST); die();
			if($_POST){
				$idArt = (isset($_POST['idArtEd']) && intval($_POST['idArtEd']) > 0) ? intval($_POST['idArtEd']) : 0;
				if($idArt == 0){
					// Validación para nuevo registro
					if(empty($_POST['txtDescripcion']) || empty($_POST['listEmpresa']) || empty($_POST['listUsuario']) || empty($_POST['txtFechaCot']) || empty($_POST['txtCotizacion']) || empty($_POST['txtImporte'])){
						$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
						echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
						die();
					}
				} else {
					// Validación para editar registro
					if($_POST['txtDescripcionEd'] == '' || $_POST['listEmpresaEd'] == '' || $_POST['listUsuarioEd'] == '' || $_POST['txtFechaCotEd'] == '' || $_POST['txtCotizacionEd'] == '' || $_POST['txtImporteEd'] == ''){
						$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
						echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
						die();
					}
				}
		
				// Variables
				if($idArt == 0){
					$strRemision = strClean($_POST['txtRemision']);
					$intReporte = strClean($_POST['txtReporte']);
					$strDescripcion = strClean($_POST['txtDescripcion']);
					$intEmpresa = intval(strClean($_POST['listEmpresa']));
					$intUsuario = intval(strClean($_POST['listUsuario']));
					$strFechaCot = strClean($_POST['txtFechaCot']);
					$strCotizacion = strClean($_POST['txtCotizacion']);
					$strOc = strClean($_POST['txtOc']);
					$strFactura = strClean($_POST['txtFactura']);
					$intImporte = floatval($_POST['txtImporte']);
					$intAbono = floatval($_POST['txtAbono']);
					$strFechaPago = strClean($_POST['txtFechaPago']);
					$strCompleto = strClean($_POST['txtComplemento']);
					$strComentario = strClean($_POST['txtComentario']);
					$intStatus = intval(strClean($_POST['listStatus']));
				}else{
					$strRemision = strClean($_POST['txtRemisionEd']);
					$intReporte = strClean($_POST['txtReporteEd']);
					$strDescripcion = strClean($_POST['txtDescripcionEd']);
					$intEmpresa = intval(strClean($_POST['listEmpresaEd']));
					$intUsuario = intval(strClean($_POST['listUsuarioEd']));
					$strFechaCot = strClean($_POST['txtFechaCotEd']);
					$strCotizacion = strClean($_POST['txtCotizacionEd']);
					$strOc = strClean($_POST['txtOcEd']);
					$strFactura = strClean($_POST['txtFacturaEd']);
					$intImporte = floatval($_POST['txtImporteEd']);
					$intAbono = floatval($_POST['txtAbonoEd']);
					$strFechaPago = strClean($_POST['txtFechaPagoEd']);
					$strCompleto = strClean($_POST['txtComplementoEd']);
					$strComentario = strClean($_POST['txtComentarioEd']);
					$intStatus = intval(strClean($_POST['listStatusEd']));
				}
		
				// IVA y RESTAN siempre calculados
				$intIva = round($intImporte * 1.16, 2);
				$intRestan = round($intImporte - $intAbono, 2);
		
				// Guardar
				$request_reg = "";
				if($idArt == 0){
					$option = 1;
					if($_SESSION['permisosMod']['w']){
						$request_reg = $this->model->insertRegistro(
							$strRemision,
							$intReporte,
							$strDescripcion,
							$intEmpresa,
							$intUsuario,
							$strFechaCot,
							$strCotizacion,
							$strOc,
							$strFactura,
							$intImporte,
							$intIva,
							$intAbono,
							$intRestan,
							$strFechaPago,
							$strCompleto,
							$strComentario,
							$intStatus
						);
					}
				}else{
					$option = 2;
					if($_SESSION['permisosMod']['u']){
						$request_reg = $this->model->updateRegistro(
							$idArt,
							$strRemision,
							$intReporte,
							$strDescripcion,
							$intEmpresa,
							$intUsuario,
							$strFechaCot,
							$strCotizacion,
							$strOc,
							$strFactura,
							$intImporte,
							$intIva,
							$intAbono,
							$intRestan, 
							$strFechaPago,
							$strCompleto,
							$strComentario,
							$intStatus
						);
					}
				}
		
				// Respuesta
				if($request_reg > 0){
					if($option == 1){
						$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
					}else{
						$arrResponse = array('status' => true, 'msg' => 'Datos actualizados correctamente.');
					}
				}else{
					$arrResponse = array('status' => false, 'msg' => 'Ya existe la cotización.');
				}
		
				sleep(1);
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
			die();
		}
		
		public function delRegistro()
		{
			if($_POST){
				if($_SESSION['permisosMod']['d'])
				{
					$intIdArt = intval($_POST['idarticulo']);
					$requestDelete = $this->model->deleteRegistro($intIdArt);
					if($requestDelete)
					{
						$arrResponse = array('status' => true, 'msg' => 'Se ha ocultado el registro.');
					}else{
						$arrResponse = array('status' => false, 'msg' => 'Error al ocultar el registro.');
					}
					echo json_encode($arrResponse,JSON_UNESCAPED_UNICODE);
				}
			}
			die();
		}
    }
?>