<?php  

	class EcModel extends Mysql
	{
		private $strNombre;
		private $strRFC;
		private $intTelefono;
		private $strEmail;

		private $intEmpresaId;
		private $intIdArt;

		private $strRemision;
		private $strReporte;
		private $strDescripcion;
		private $intEmpresa;
		private $intUsuario;
		private $strFechaCot;
		private $strCotizacion;
		private $strOc;
		private $strFactura;
		private $intImporte;
		private $intIva;
		private $intAbono;
		private $intRestan;
		private $strFechaPago;
		private $strComplemento;
		private $strComentario;
		private $intStatus;

		public function __construct()
		{
			parent::__construct();
		}

        public function selectArticulos($selectEmp = null)
		{
			$where = "";

			if (!empty($selectEmp)) {
				$where = " AND i.empresaid = '{$selectEmp}'";
			}

			$sql = "SELECT i.idarticulo,i.remision,i.reporte,i.descripcion,e.nombreemp AS nombreemp,u.nombreusuario AS nombreusuario,i.fechacot,i.cotizacion,i.oc,i.factura,i.importe,i.iva,i.abono,i.restan,i.fechapago,i.complemento,i.comentario,i.status
			FROM inventario i
			INNER JOIN empresas e ON i.empresaid = e.idemp
			INNER JOIN usuarioemp u ON i.usuarioid = u.idusuario
			WHERE i.status != 4 $where";

			$request = $this->select_all($sql);
			return $request;
		}

        public function selectAllArticulos()
		{
			$sql = "SELECT i.idarticulo,i.remision,i.reporte,i.descripcion,e.nombreemp AS nombreemp,u.nombreusuario AS nombreusuario,i.fechacot,i.cotizacion,i.oc,i.factura,i.importe,i.iva,i.abono,i.restan,i.fechapago,i.complemento,i.comentario,i.status
			FROM inventario i
			INNER JOIN empresas e ON i.empresaid = e.idemp
			INNER JOIN usuarioemp u ON i.usuarioid = u.idusuario
			WHERE i.status != 4 ";

			$request = $this->select_all($sql);
			return $request;
		}


		public function selectUsuariosEmp(int $empresaid){
            $this->intEmpresaId = $empresaid;
			$sql = "SELECT idusuario, nombreusuario, status FROM usuarioemp WHERE empresaid = '$this->intEmpresaId'";
			$request = $this->select_all($sql);
			return $request;
		}

		public function selectEc(int $idarticulo){
			$this->intIdArt = $idarticulo;
			$sql = "SELECT i.idarticulo, i.remision, i.reporte, i.descripcion, i.empresaid, e.nombreemp, i.usuarioid, u.nombreusuario, i.fechacot, i.cotizacion, i.oc, i.factura, i.importe, i.abono, i.fechapago, i.complemento, i.comentario, i.status FROM inventario i INNER JOIN empresas e ON i.empresaid = e.idemp INNER JOIN usuarioemp u ON i.usuarioid = u.idusuario WHERE i.idarticulo = '$this->intIdArt'";
			$request = $this->select($sql);
			return $request;
		}

		public function insertRegistro(string $remision, string $reporte, string $descripcion, int $empresa, int $usuario, string $fechacot, string $cotizacion, string $oc, string $factura, float $importe, float $iva, float $abono, float $restan, string $fechapago, string $complemento, string $comentario, int $status){
			$this->strRemision = $remision;
			$this->strReporte = $reporte;
			$this->strDescripcion = $descripcion;
			$this->intEmpresa = $empresa;
			$this->intUsuario = $usuario;
			$this->strFechaCot = $fechacot;
			$this->strCotizacion = $cotizacion;
			$this->strOc = $oc;
			$this->strFactura = $factura;
			$this->intImporte = $importe;
			$this->intIva = $iva;
			$this->intAbono = $abono;
			$this->intRestan = $restan;
			$this->strFechaPago = $fechapago;
			$this->strComplemento = $complemento;
			$this->strComentario = $comentario;
			$this->intStatus = $status;
			$return = 0;

			$sql = "SELECT * FROM inventario WHERE cotizacion = '{$this->strCotizacion}'";
			$request = $this->select_all($sql);
			if(empty($request))
			{
				$query_insert = "INSERT INTO inventario(remision,reporte,descripcion,empresaid,usuarioid,fechacot,cotizacion,oc,factura,importe,iva,abono,restan,fechapago,complemento,comentario,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
				$arrData = array(
					$this->strRemision,
					$this->strReporte,
					$this->strDescripcion,
					$this->intEmpresa,
					$this->intUsuario,
					$this->strFechaCot,
					$this->strCotizacion,
					$this->strOc,
					$this->strFactura,
					$this->intImporte,
					$this->intIva,
					$this->intAbono,
					$this->intRestan,
					$this->strFechaPago,
					$this->strComplemento,
					$this->strComentario,
					$this->intStatus
				);
				$request_insert = $this->insert($query_insert,$arrData);
				$return = $request_insert;
			}else{
				$return = 0;
			}
			return $return;
		}

		public function updateRegistro(int $idArt, string $remision, string $reporte, string $descripcion, int $empresa, int $usuario, string $fechacot, string $cotizacion, string $oc, string $factura, float $importe, float $iva, float $abono, float $restan, string $fechapago, string $complemento, string $comentario, int $status){
			$this->intIdArt = $idArt;
			$this->strRemision = $remision;
			$this->strReporte = $reporte;
			$this->strDescripcion = $descripcion;
			$this->intEmpresa = $empresa;
			$this->intUsuario = $usuario;
			$this->strFechaCot = $fechacot;
			$this->strCotizacion = $cotizacion;
			$this->strOc = $oc;
			$this->strFactura = $factura;
			$this->intImporte = $importe;
			$this->intIva = $iva;
			$this->intAbono = $abono;
			$this->intRestan = $restan;
			$this->strFechaPago = $fechapago;
			$this->strComplemento = $complemento;
			$this->strComentario = $comentario;
			$this->intStatus = $status;
		
			$sql = "SELECT * FROM inventario WHERE cotizacion = '{$this->strCotizacion}' AND idarticulo != {$this->intIdArt}";
			$request = $this->select_all($sql);
		
			if(empty($request)){
				$sql = "UPDATE inventario 
						SET remision = ?, reporte = ?, descripcion = ?, empresaid = ?, usuarioid = ?, fechacot = ?, cotizacion = ?, oc = ?, factura = ?, importe = ?, iva = ?, abono = ?, restan = ?, fechapago = ?, complemento = ?, comentario = ?, status = ? 
						WHERE idarticulo = ?";
				$arrData = array(
					$this->strRemision,
					$this->strReporte,
					$this->strDescripcion,
					$this->intEmpresa,
					$this->intUsuario,
					$this->strFechaCot,
					$this->strCotizacion,
					$this->strOc,
					$this->strFactura,
					$this->intImporte,
					$this->intIva,
					$this->intAbono,
					$this->intRestan,
					$this->strFechaPago,
					$this->strComplemento,
					$this->strComentario,
					$this->intStatus,
					$this->intIdArt
				);
				$request = $this->update($sql, $arrData);
			}else{
				$request = 0;
			}
			return $request;
		}

		public function deleteRegistro(int $idarticulo)
		{
			$this->intIdArt = $idarticulo;
			$sql = "UPDATE inventario SET status = ? WHERE idarticulo = $this->intIdArt ";
			$arrData = array(4);
			$request = $this->update($sql,$arrData);
			return $request;
		}

    }
?>