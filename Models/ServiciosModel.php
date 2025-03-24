<?php  

    // require_once("Libraries/Core/Mysql.php");
	class ServiciosModel extends Mysql
	{
        
		// public function selectServicios()
		// {
		// 	$sql = "SELECT idsuscripcion, nombre, email, DATE_FORMAT(datecreated, '%d/%m/%Y') as fecha FROM suscripciones ORDER BY idsuscripcion DESC";
        //     $request = $this->select_all($sql);
        //     return $request;
		// }
        public function __construct()
		{
			parent::__construct();
		}

        public function cantServicios(){
            $sql = "SELECT COUNT(*) as total_registros FROM producto WHERE status = 1 AND categoriaid = ". CSERVICIO ." ";
            $result_register = $this->select($sql);
            $total_registro = $result_register;
            return $total_registro;
        }

        public function getServiciosPag($desde, $porpagina)
       {
            $sql = "SELECT
                p.idproducto,
                p.codigo,
                p.nombre,
                p.desc_corta,
                p.descripcion,
                p.categoriaid,
                c.nombre as categoria,
                p.precio,
                p.ruta,
                p.stock
            FROM producto p INNER JOIN categoria c 
            ON p.categoriaid = c.idcategoria
            WHERE p.status = 1 AND categoriaid = ". CSERVICIO ." ORDER BY p.idproducto DESC LIMIT $desde,$porpagina ";
            $request = $this->select_all($sql);
            if(count($request) > 0){
                for ($c=0; $c < count($request); $c++) { 
                    $intIdProducto = $request[$c]['idproducto'];
                    $sqlImg = "SELECT img FROM imagen WHERE productoid = $intIdProducto";
                    $arrImg = $this->select_all($sqlImg);
                    if(count($arrImg) > 0){
                        for ($i=0; $i < count($arrImg) ; $i++) { 
                            $arrImg[$i]['url_image'] = media().'images/uploads/'.$arrImg[$i]['img'];
                        }
                    }
                    $request[$c]['images'] = $arrImg;
                }
            }
            return $request;
        } 

    }

?>