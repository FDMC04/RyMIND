<?php  

	class CotizacionesModel extends Mysql
	{
		public $intId;
        
		public function selectCotizaciones()
        {
            $sql = "SELECT id, servicio, correo, direccion, info, DATE_FORMAT(fecha, '%d/%m/%Y') as fecha, status 
                    FROM cotizacion 
                    WHERE status != 0 
                    ORDER BY id DESC";
            $request = $this->select_all($sql);
            return $request;
        }

		public function upCotizacion(int $id)
		{
			$this->intId = $id;
            $sql = "UPDATE cotizacion SET status = ? WHERE id = $this->intId ";
            $arrData = array(2);
            $request = $this->update($sql,$arrData);
            if($request)
            {
                $request = 'ok';
            }else{
                $request = 'error';
            }
			return $request;
		}
        
		public function deleteCotizacion(int $id)
		{
			$this->intId = $id;
            $sql = "UPDATE cotizacion SET status = ? WHERE id = $this->intId ";
            $arrData = array(0);
            $request = $this->update($sql,$arrData);
            if($request)
            {
                $request = 'ok';
            }else{
                $request = 'error';
            }
			return $request;
		}

    }

?>