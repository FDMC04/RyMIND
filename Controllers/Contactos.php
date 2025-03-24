<?php

	class Contactos extends Controllers{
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
			getPermisos(MDCONTACTOS);
		}

		public function Contactos()
		{
			if(empty($_SESSION['permisosMod']['r'])){
				header("Location: " . base_url(). '/dashboard');
			}
			$data['page_tag'] = "Contactos";
			$data['page_title'] = "CONTACTOS <small>Tienda Virtual</small>";
			$data['page_name'] = "contactos";
			$data['page_functions_js'] = "functions_contactos.js";
			$this->views->getView($this,"contactos",$data);
		}

        public function getContactos(){
            if($_SESSION['permisosMod']['r'])
			{
				$arrData = $this->model->selectContactos();
                for($i=0; $i < count($arrData); $i++){
                    $btnView = '';
                    if($_SESSION['permisosMod']['r']){
						$btnView = '<button class="btn btn-info btn-sm btnViewInfo" onClick="fntViewInfo('.$arrData[$i]['id']. ')" title="Ver mensaje"><i class="far fa-eye"></i></button> ';
					}

					$arrData[$i]['options'] = '<div class="text-center">'.$btnView.'</div>';
                }
				echo json_encode($arrData,JSON_UNESCAPED_UNICODE);
            }
            die();
        }

		public function getMensaje($idmensaje){
			if($_SESSION['permisosMod']['r']){
				$idmensaje = intval($idmensaje);
				if($idmensaje > 0)
				{
					$arrData = $this->model->selectMensaje($idmensaje);
					if(empty($arrData)){
						$arrResponse = array('status' => false, 'msg' => 'Datos no encontrados');
					}else{
						$arrResponse = array('status' => true, 'data' => $arrData);
					}
					// dep($arrResponse);
					echo json_encode($arrResponse,JSON_UNESCAPED_UNICODE);
				}
			}
			die();	
		}
    }

?>