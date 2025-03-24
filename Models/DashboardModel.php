<?php  

	class DashboardModel extends Mysql
	{
		public function __construct()
		{
			parent::__construct();
		}

        public function cantUsuarios(){
            $sql = "SELECT COUNT(*) as total FROM persona WHERE status != 0";
            $request = $this->select($sql);
            $total = $request['total'];
            return $total;
        }

        public function cantClientes(){
            $sql = "SELECT COUNT(*) as total FROM persona WHERE status != 0 AND rolid = ".RCLIENTES;
            $request = $this->select($sql);
            $total = $request['total'];
            return $total;
        }
        
        public function cantProductos(){
            $sql = "SELECT COUNT(*) as total FROM producto WHERE status != 0";
            $request = $this->select($sql);
            $total = $request['total'];
            return $total;
        }
        
        public function cantPedidos(){
            $rolid = $_SESSION['userData']['idrol'];
            $idUser = $_SESSION['userData']['idpersona'];
            $where = "";
            if($rolid == RCLIENTES){
                $where = " WHERE personaid = ".$idUser;
            }
            $sql = "SELECT COUNT(*) as total FROM pedido ".$where;
            $request = $this->select($sql);
            $total = $request['total'];
            return $total;
        }

        public function lastOrders(){
            $rolid = $_SESSION['userData']['idrol'];
            $idUser = $_SESSION['userData']['idpersona'];
            $where = "";
            if($rolid == RCLIENTES){
                $where = " WHERE p.personaid = ".$idUser;
            }
            $sql = "SELECT p.idpedido, CONCAT(pr.nombres,' ',pr.apellidos) as nombre, p.monto, p.status FROM pedido p INNER JOIN persona pr ON p.personaid = pr.idpersona $where ORDER BY p.idpedido DESC LIMIT 10 ";
            $request = $this->select_all($sql);
            return $request;
        }

        public function SelectPagosMes(int $fechaA, int $mes){
            $sql = "SELECT p.tipopagoid, tp.tipopago, COUNT(p.tipopagoid) as cantidad, SUM(p.monto) as total FROM pedido p INNER JOIN tipopago tp ON p.tipopagoid = tp.idtipopago WHERE MONTH(p.fecha)= '{$mes}' AND YEAR(p.fecha) = '{$fechaA}' GROUP BY tipopagoid";
            $pagos = $this->select_all($sql);
            $meses = Meses();
            $arrData = array('fechaA' => $fechaA, 'mes' => $meses[intval($mes - 1)] , 'tipospago' => $pagos);
            return $arrData;
        }

        public function SelectVentasMes(int $fechaA, int $mes){
            $rolid = $_SESSION['userData']['idrol'];
            $idUser = $_SESSION['userData']['idpersona'];
            $where = "";
            if($rolid == RCLIENTES){
                $where = " AND personaid = ".$idUser;
            }
            $totalVentasMes = 0;
            $arrVentasDias = array();
            $dias = cal_days_in_month(CAL_GREGORIAN,$mes,$fechaA);
            $n_dia = 1;
            for($i=0; $i < $dias; $i++){
                $date = date_create($fechaA."-".$mes."-".$n_dia);
                $fechaVenta = date_format($date,"Y-m-d");
                $sql = "SELECT DAY(fecha) as dia, COUNT(idpedido) AS cantidad, SUM(monto) AS total FROM pedido WHERE DATE(fecha) = '{$fechaVenta}' AND status = 'Completo' ".$where;
                $ventaDia = $this->select($sql);
                $ventaDia['dia'] = $n_dia;
                $ventaDia['total'] = $ventaDia['total'] == "" ? 0 : $ventaDia['total'];
                $totalVentasMes += $ventaDia['total'];
                array_push($arrVentasDias, $ventaDia);
                $n_dia++;
            }
            $meses = Meses();
            $arrData = array('fechaA' => $fechaA, 'mes' => $meses[intval($mes - 1)] , 'total' => $totalVentasMes, 'ventas' => $arrVentasDias);
            return $arrData;
        }

        public function SelectVentasFA(int $fechaA){
            $arrMVentas = array();
            $arrMeses = Meses();
            for ($i=1; $i <= 12; $i++) {
                $arrData = array('fechaA'=>'','no_mes'=>'','mes'=>'','venta'=>'');
                $sql = "SELECT '{$fechaA}' AS fechaA, '{$i}' AS mes, SUM(monto) AS venta FROM pedido WHERE MONTH(fecha) = '{$i}' AND YEAR(fecha) = '{$fechaA}' AND status = 'Completo' GROUP BY MONTH(fecha)";
                $ventaMes = $this->select($sql);
                $arrData['mes'] = $arrMeses[$i-1];
                if(empty($ventaMes)){
                    $arrData['fechaA'] = $fechaA;
                    $arrData['no_mes'] = $i;
                    $arrData['venta'] = 0;
                }else{
                    $arrData['fechaA'] = $ventaMes['fechaA'];
                    $arrData['no_mes'] = $ventaMes['mes'];
                    $arrData['venta'] = $ventaMes['venta'];
                }
                array_push($arrMVentas,$arrData);
            }
            $arrVentas = array('fechaA' => $fechaA, 'meses' => $arrMVentas);
            return $arrVentas;
        }
        
        public function productosTen(){
            $sql = "SELECT * FROM producto WHERE status = 1 AND categoriaid != ". CSERVICIO ." ORDER BY idproducto DESC LIMIT 10";
            $request = $this->select_all($sql);
            return $request;
        }

	}

?>