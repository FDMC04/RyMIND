<?php

	class Cotizaciones extends Controllers{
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
			getPermisos(MCOTIZACIONES);
		}

		public function Cotizaciones()
		{
			if(empty($_SESSION['permisosMod']['r'])){
				header("Location: " . base_url(). '/dashboard');
			}
			$data['page_tag'] = "Cotizaciones";
			$data['page_title'] = "COTIZACIONES <small>Tienda Virtual</small>";
			$data['page_name'] = "cotizaciones";
			$data['page_functions_js'] = "functions_cotizaciones.js";
			$this->views->getView($this,"cotizaciones",$data);
		}

        public function getCotizaciones(){
            if($_SESSION['permisosMod']['r'])
			{
                if($_SESSION['permisosMod']['r'])
                {
				    $arrData = $this->model->selectCotizaciones();
                }

                for ($i=0; $i < count($arrData); $i++) { 
                    $btnView = '';
                    $btnEdit = '';
                    $btnDelete = '';
                
                    if($arrData[$i]['status'] == 1) {
                        $arrData[$i]['status'] = '<span class="badge badge-warning">Sin Revisar</span>';
                    } else if($arrData[$i]['status'] == 2) {
                        $arrData[$i]['status'] = '<span class="badge badge-primary">Cotizado</span>';
                    }else{
                        $arrData[$i]['status'] = '<span class="badge badge-danger">Baja</span>';
                    }
                    if($_SESSION['permisosMod']['u']){
                        $btnEdit = '<button class="btn btn-primary btn-sm btnEditCliente" onClick="fntEditInfo(this,'.$arrData[$i]['id'].')" title="Editar cotización"><i class="fa-solid fa-pencil"></i></button>';
                    }
                    if($_SESSION['permisosMod']['d']){
                        $btnDelete = '<button class="btn btn-danger btn-sm btnDelCliente" onClick="fntDelInfo('.$arrData[$i]['id'].')" title="Eliminar cotización"><i class="fa-solid fa-trash-alt"></i></button> ';
                    }
                
                    // IMPORTANTE: agregar el campo 'options' que el DataTable espera
                    $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';
                }
                
				echo json_encode($arrData,JSON_UNESCAPED_UNICODE);
            }
            die();
        }

        public function updateCotizacion()
		{
			if ($_POST) {
				if($_SESSION['permisosMod']['u'])
				{
					$intId = intval($_POST['id']);
					$requestDelete = $this->model->upCotizacion($intId);
					if($requestDelete == "ok")
					{
						$arrResponse = array('status' => true, 'msg' => 'Se actualizo el estado a cotizado');
					}else{
						$arrResponse = array('status' => false, 'msg' => 'Error al actualizar el estado.');
					}
					echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
				}
			}
			die();
		}

        public function delCotizacion()
		{
			if ($_POST) {
				if($_SESSION['permisosMod']['d'])
				{
					$intId = intval($_POST['id']);
					$requestDelete = $this->model->deleteCotizacion($intId);
					if($requestDelete == "ok")
					{
						$arrResponse = array('status' => true, 'msg' => 'Se ha eliminado la cotización');
					}else{
						$arrResponse = array('status' => false, 'msg' => 'Error al eliminar la cotización.');
					}
					echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
				}
			}
			die();
		}
    }

?>