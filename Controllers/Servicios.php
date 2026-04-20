<?php
	class Servicios extends Controllers{
		public function __construct()
		{
			parent::__construct();
			session_start();
			// sessionStart();
			getPermisos(MPAGINAS);
		}
		public function servicios($params = null)
		{
			$pageContent = getPageRout("servicios");
			if(empty($pageContent)){
				header("location: ".base_url());
			}else{
				$pagina = 1; // Por defecto
				if(!empty($params)){
					$arrParams = explode(",",$params);
					if(is_numeric($arrParams[0])){
						$pagina = $arrParams[0];
					}
				}
				$cantServicios = $this->model->cantServicios();
				$total_registro = $cantServicios['total_registros'];
				$desde = ($pagina - 1) * PROPORPAGINA;
				$total_paginas = ceil($total_registro / PROPORPAGINA);
				$data['servicios'] = $this->model->getServiciosPag($desde,PROPORPAGINA);
				$data['pagina'] = $pagina;
				$data['total_paginas'] = $total_paginas;
				$data['page_tag'] = NOMBRE_EMPRESA;
				$data['page_title'] = NOMBRE_EMPRESA.' - '.$pageContent['titulo'];
				$data['page_name'] = $pageContent['titulo'];
				$data['page'] = $pageContent;
				$this->views->getView($this,"servicios",$data);
			}
		}

		public function page($pagina = 1)
		{
			$pageContent = getPageRout("servicios");
			if(empty($pageContent)){
				header("location: ".base_url());
			}else{
				$cantServicios = $this->model->cantServicios();
				$total_registro = $cantServicios['total_registros'];
				$desde = ($pagina - 1) * PROPORPAGINA;
				$total_paginas = ceil($total_registro / PROPORPAGINA);

				$data['servicios'] = $this->model->getServiciosPag($desde,PROPORPAGINA);
				$data['pagina'] = $pagina;
				$data['total_paginas'] = $total_paginas;

				$data['page_tag'] = NOMBRE_EMPRESA;
				$data['page_title'] = NOMBRE_EMPRESA.' - '.$pageContent['titulo'];
				$data['page_name'] = $pageContent['titulo'];
				$data['page'] = $pageContent;

				$this->views->getView($this,"servicios",$data);
			}
		}

	}

?>