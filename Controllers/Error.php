<?php

	class Errors extends Controllers{
		public function __construct()
		{
			parent::__construct();
			session_start();
		}

		public function notFound()
		{
            $pageContent = getPageRout("not-found");
			if(empty($pageContent)){
				header("location: ".base_url());
			}else{
                $data['page_tag'] = NOMBRE_EMPRESA;
                $data['page_title'] = NOMBRE_EMPRESA.' - '.$pageContent['titulo'];
                $data['page_name'] = $pageContent['titulo'];
                $data['page'] = $pageContent;
				$this->views->getView($this,"error",$data);
			}
		}
	}

	$notFound = new Errors();
	$notFound->notFound();

?>