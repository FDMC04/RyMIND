<?php

	class Dashboard extends Controllers{
		public function __construct()
		{
			// sessionStart();
			session_start();
			parent::__construct();
			if(empty($_SESSION['login']))
			{
				header('location: '.base_url().'/login');
			}
            getPermisos(MDASHBOARD);

		}

		public function dashboard()
		{
			$data['page_id'] = 2;
			$data['page_tag'] = "Dashboard - Tienda Virtual";
			$data['page_title'] = "Dashboard - Tienda Virtual";
			$data['page_name'] = "dashboard";
			$data['page_functions_js'] = "functions_dashboard.js";
			$data['usuarios'] = $this->model->cantUsuarios();
			$data['clientes'] = $this->model->cantClientes();
			$data['productos'] = $this->model->cantProductos();
			$data['pedidos'] = $this->model->cantPedidos();
			$data['lastOrders'] = $this->model->lastOrders();
			$data['productosTen'] = $this->model->productosTen();

			$fechaA = date('Y');
			$mes = date('m');

			$data['pagosMes'] = $this->model->SelectPagosMes($fechaA,$mes);

			$data['ventasMDia'] = $this->model->SelectVentasMes($fechaA,$mes);

			$data['ventasFA'] = $this->model->SelectVentasFA($fechaA);
			// dep(json_encode($data['ventasMDia']));exit;
			// dep($data['pagosMes']);
			// dep($data['ventasFA']);
			if($_SESSION['userData']['idrol'] == RCLIENTES){
				$this->views->getView($this,"dashboardCliente",$data);
			}else {
				$this->views->getView($this,"dashboard",$data);
			}
		}

		public function tipoPagoMes(){
			if($_POST){
				$grafica = "tipoPagoMes";
				$nFecha = str_replace(" ","",$_POST['fecha']);
				$arrFecha = explode('-',$nFecha);
				$mes = $arrFecha[0];
				$a = $arrFecha[1];
				$pagos = $this->model->selectPagosMes($a,$mes);

				$script = getFile("Template/Modals/graficas",$pagos);
				echo $script;
				// dep($pagos); die();
			}
		}
		
		public function ventasMes(){
			if($_POST){
				$grafica = "ventasMes";
				$nFecha = str_replace(" ","",$_POST['fecha']);
				$arrFecha = explode('-',$nFecha);
				$mes = $arrFecha[0];
				$a = $arrFecha[1];
				$pagos = $this->model->SelectVentasMes($a,$mes);

				$script = getFile("Template/Modals/graficas",$pagos);
				echo $script;
				// dep($pagos); die();
			}
		}
		
		public function ventasA(){
			if($_POST){
				$grafica = "ventasA";
				$a = intval($_POST['fecha']);
				$pagos = $this->model->SelectVentasFA($a);

				$script = getFile("Template/Modals/graficas",$pagos);
				echo $script;
				// dep($pagos); die();
			}
		}
	}

?>