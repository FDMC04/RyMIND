<?php
	class Nosotros extends Controllers{
		public function __construct()
		{
			parent::__construct();
			session_start();
			getPermisos(MPAGINAS);
		}

		public function nosotros()
		{
			$data['page_tag'] = NOMBRE_EMPRESA;
			$data['page_title'] = NOMBRE_EMPRESA;
			$data['page_name'] = "tienda_virtual";
			$data['page'] = getPageRout("nosotros");
			if(empty($data['page'])){
				header("location: ".base_url());
			}
			$this->views->getView($this,"nosotros",$data);
		}
	}

?>