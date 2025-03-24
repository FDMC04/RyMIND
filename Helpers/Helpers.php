<?php  
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

	require 'Libraries/phpmailer/Exception.php';
	require 'Libraries/phpmailer/PHPMailer.php';
	require 'Libraries/phpmailer/SMTP.php';

	// Retorna la url del proyecto
	function base_url()
	{
		return BASE_URL;
	}

	// 
	function media()
	{
		return BASE_URL."/Assets/";
	}

	// Muestra informacion formateada
	function dep ($data)
	{
		$format = print_r('<pre>');
		$format .= print_r($data);
		$format .= print_r('</pre>');
		return $format;
	}

	function headerAdmin($data="")
	{
		$view_header = "Views/Template/header_admin.php";
		require_once ($view_header);
	}

	function footerAdmin($data="")
	{
		$view_footer = "Views/Template/footer_admin.php";
		require_once($view_footer);
	}

	function headerTienda($data="")
	{
		$view_header = "Views/Template/header_tienda.php";
		require_once ($view_header);
	}

	function footerTienda($data="")
	{
		$view_footer = "Views/Template/footer_tienda.php";
		require_once($view_footer);
	}

	function getModal(string $nameModal, $data)
	{
		$view_modal = "Views/Template/Modals/{$nameModal}.php";
		require_once $view_modal;
	}

	function getFile(string $url, $data)
	{
		ob_start();
		require_once("Views/{$url}.php");
		$file = ob_get_clean();
		return $file;
	}

	// Envio de correos
	function sendEmail($data,$template)
	{
		if(ENVIRONMENT == 1){
			$asunto = $data['asunto'];
			$emailDestino = $data['email'];
			$empresa = NOMBRE_REMITENTE;
			$remitente = EMAIL_REMITENTE;
			$emailCopia = !empty($data['emailCopia']) ? $data['emailCopia'] : "";
			// Envio de correo
			$de = "MINE-Version: 1.0\r\n";
			$de .= "Content-type: text/html; charset=URF-8\r\n";
			$de .= "From: {$empresa} <{$remitente}>\r\n";
			$de .= "Bcc: $emailCopia\r\n";
			ob_start();
			require_once("Views/Template/Email/".$template.".php");
			$mensaje = ob_get_clean();
			$send = mail($emailDestino, $asunto, $mensaje, $de);
			return $send;
		}else{
			$mail = new PHPMailer(true);
			ob_start();
			require_once("Views/Template/Email/".$template.".php");
			$mensaje = ob_get_clean();
	
			try {
				//Server settings
				$mail->SMTPDebug = 0;                      //Enable verbose debug output
				$mail->isSMTP();                                            //Send using SMTP
				$mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
				$mail->SMTPAuth   = true;                                   //Enable SMTP authentication
				$mail->Username   = 'fdmcpruebas@gmail.com';                     //SMTP username
				$mail->Password   = 'sfce pkgg dnco nnzy';                               //SMTP password
				$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
				$mail->Port = 587;                                  //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
	
				//Recipients
				$mail->setFrom('franciscodanielmzca@gmail.com', 'Servidor Local');
				$mail->addAddress($data['email']);     //Add a recipient
				// Sirven para enviar copia del correo
				// $mail->addAddress('ellen@example.com');               //Name is optional
				// $mail->addReplyTo('info@example.com', 'Information');
				// $mail->addCC('cc@example.com');
				if(!empty($data['emailCopia'])){
					$mail->addBCC($data['emailCopia']);
				}
	
				// Sirven para enviar un archivo adjunto
				//Attachments
				// $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
				// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
	
				//Content
				$mail->isHTML(true);                                  //Set email format to HTML
				$mail->Subject = $data['asunto'];
				$mail->Body    = $mensaje;
				// $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
	
				$mail->send();
				return true;
			} catch (Exception $e) {
				return false;
			}
		}
	}

	function getPermisos(int $idmodulo)
	{
		require_once ("Models/PermisosModel.php");
		$objPermisos = new PermisosModel();
		if(!empty($_SESSION['userData'])){
			$idrol = $_SESSION['userData']['idrol'];
			$arrPermisos = $objPermisos->permisosModulo($idrol);
			$permisos = '';
			$permisosMod = '';

			if(count($arrPermisos) > 0){
				$permisos = $arrPermisos;
				$permisosMod = isset($arrPermisos[$idmodulo]) ? $arrPermisos[$idmodulo] : "";
			}
			$_SESSION['permisos'] = $permisos;
			$_SESSION['permisosMod'] = $permisosMod;
		}
	}

	function sessionUser(int $idpersona)
	{
		require_once ("Models/LoginModel.php");
		$objLogin = new LoginModel();
		$request = $objLogin->sessionLogin($idpersona);
		return $request;
	}

	// 
	function sessionStart(){
		session_start();
		$inactive = 9000;
		if(isset($_SESSION['timeout']))
		{
			$session_in = time() - $_SESSION['inicio'];
			if($session_in > $inactive)
			{
				header("Location: ".BASE_URL."/logout");
			}
		}else{
			header("Location: ".BASE_URL."/logout");
		}
	}

	// Funcion para guardar la imagen
	function uploadImage(array $data, string $name)
	{
		$url_temp = $data['tmp_name'];
		$destino = 'Assets/images/uploads/'.$name;
		$move = move_uploaded_file($url_temp, $destino);
		return $move;
	}

	function deleteFile(string $name){
		unlink('Assets/images/uploads/'.$name);
	}

	// Eliminar excesos de espacios entre palabras
	function strClean($strCadena)
	{
		$string = preg_replace(['/\s+/','/^\s|\s$/'],[' ',''], $strCadena);
		$string = trim($string); // Elimina espacios en blanco al inicio y al final
		$string = stripslashes($string); // Elimina las \ invertidas
		$string = str_ireplace("<script>","",$string);
		$string = str_ireplace("</script>","",$string);
		$string = str_ireplace("<script src>","",$string);
		$string = str_ireplace("<script type=>","",$string);
		$string = str_ireplace("SELECT * FROM","",$string);
		$string = str_ireplace("DELETE FROM","",$string);
		$string = str_ireplace("INSERT INTO","",$string);
		$string = str_ireplace("SELECT COUNT(*) FROM","",$string);
		$string = str_ireplace("DROP TABLE","",$string);
		$string = str_ireplace("OR '1'='1","",$string);
		$string = str_ireplace('OR "1"="1',"",$string);
		$string = str_ireplace('OR ´1´=´1',"",$string);
		$string = str_ireplace("is NULL; --","",$string);
		$string = str_ireplace("is NULL; --","",$string);
		$string = str_ireplace("LIKE '","",$string);
		$string = str_ireplace('LIKE "',"",$string);
		$string = str_ireplace("LIKE ´","",$string);
		$string = str_ireplace("OR 'a'='a","",$string);
		$string = str_ireplace('OR "a"="a',"",$string);
		$string = str_ireplace("OR ´a´=´a","",$string);
		$string = str_ireplace("--","",$string);
		$string = str_ireplace("^","",$string);
		$string = str_ireplace("[","",$string);
		$string = str_ireplace("]","",$string);
		$string = str_ireplace("==","",$string);
		return $string;
	}

	// Limpiar cadena
	function clear_cadena(string $cadena){
		// Reemplazamos la A y a
		$cadena = str_replace(
			array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
	        array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
	        $cadena
		);

		//Reemplazamos la E y e
        $cadena = str_replace(
        array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
        array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
        $cadena );
 
        //Reemplazamos la I y i
        $cadena = str_replace(
        array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
        array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
        $cadena );
 
        //Reemplazamos la O y o
        $cadena = str_replace(
        array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
        array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
        $cadena );
 
        //Reemplazamos la U y u
        $cadena = str_replace(
        array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
        array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
        $cadena );
 
        //Reemplazamos la N, n, C y c
        $cadena = str_replace(
        array('Ñ', 'ñ', 'Ç', 'ç',',','.',';',':'),
        array('N', 'n', 'C', 'c','','','',''),
        $cadena
        );
        return $cadena;
	}

	// Genera una contraseña de 10 caracteres
	function passGenerator($length = 10)
	{
		$pass = "";
		$longitudPass=$length;
		$cadena = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
		$longitudCadena=strlen($cadena);

		for($i=1; $i<=$longitudPass; $i++)
		{
			$pas = rand(0,$longitudCadena-1);
			$pass .= substr($cadena,$pas,1);
		}
		return $pass;
	}

	// Genera un token
	function token()
	{
		$r1 = bin2hex(random_bytes(10));
		$r2 = bin2hex(random_bytes(10));
		$r3 = bin2hex(random_bytes(10));
		$r4 = bin2hex(random_bytes(10));
		$token = $r1.'-'.$r2.'-'.$r3.'-'.$r4;
		return $token;
	}

	// Formato para valores monetarios
	function formatMoney($cantidad)
	{
		$cantidad = number_format($cantidad,2,SPD,SPM);
		return $cantidad;
	}

	function getTokenPaypal(){
		$paylogin = curl_init(URLPAYPAL."/v1/oauth2/token");
		// Verifica el certificado SSL en la conexion
		curl_setopt($paylogin, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($paylogin, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($paylogin, CURLOPT_USERPWD, IDCLIENTE.":".SECRET);
		curl_setopt($paylogin, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		$result = curl_exec($paylogin);
		$err = curl_error($paylogin);
		curl_close($paylogin);
		if($err){
			$result = "CURL Error #: " . $err;
		}else{
			$objData = json_decode($result);
			$request = $objData->access_token;
		}
		return $request;
	}

	function getTokenSkyprodx(){
		$envio = curl_init(URLSKYDROPX."/api/v1/oauth/token");
		curl_setopt($envio, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($envio, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($envio, CURLOPT_USERPWD, LLAVE.":".LLAVESECRETA);
		curl_setopt($envio, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		$result = curl_exec($envio);
		$err = curl_error($envio);
		curl_close($envio);
		if($err){
			$result = "CURL Error #: " . $err;
		}else{
			$objData = json_decode($result);
			$request = $objData->access_token;
		}
		return $request;
	}

	function getOrdenesSkydropx(){
		$orden = curl_init(URLSKYDROPX."/api/v1/orders");
		curl_setopt($orden, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($orden, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($orden, CURLOPT_USERPWD, LLAVE.":".LLAVESECRETA);
		curl_setopt($orden, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		$result = curl_exec($orden);
		$err = curl_error($orden);
		curl_close($orden);
		if($err){
			$result = "CURL Error #: " . $err;
		}else{
			$objData = json_decode($result);
			$request = $objData->access_token;
		}
		return $request;
	}

	function CurlConnectionGet(string $ruta, string $contentType = null, string $token){
		$content_type = $contentType != null ? $contentType : "application/x-wwwxform-urlencoded";
		if($token != null){
			$arrHeader = array('Content-Type:'.$content_type,
		'Authorization: Bearer '.$token);
		}else{
			$arrHeader = array('Content-Type:'.$content_type);
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ruta);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $arrHeader);
		$result = curl_exec($ch);
		$err = curl_error($ch);
		curl_close($ch);
		if($err){
			$request = "CURL Error #: " . $err;
		}else{
			$request = json_decode($result);
		}
		return $request;
	}

	function CurlConnectionPost(string $ruta, string $contentType = null, string $token){
		$content_type = $contentType != null ? $contentType : "application/x-wwwxform-urlencoded";
		if($token != null){
			$arrHeader = array('Content-Type:'.$content_type,
		'Authorization: Bearer '.$token);
		}else{
			$arrHeader = array('Content-Type:'.$content_type);
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ruta);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $arrHeader);
		$result = curl_exec($ch);
		$err = curl_error($ch);
		curl_close($ch);
		if($err){
			$request = "CURL Error #: " . $err;
		}else{
			$request = json_decode($result);
		}
		return $request;
	}

	function Meses(){
		$meses = array(
			"Enero",
			"Febrero",
			"Marzo",
			"Abril",
			"Mayo",
			"Junio",
			"Julio",
			"Agosto",
			"Septiembre",
			"Octubre",
			"Noviembre",
			"Diciembre",
		);
		return $meses;
	}

	function getCatFooter(){
		require_once ("Models/CategoriasModel.php");
		$objCategoria = new CategoriasModel();
		$request = $objCategoria->getCatFooter();
		return $request;
	}

	function getInfoPage(int $idpagina){
		require_once("Libraries/Core/Mysql.php");
		$con = new Mysql();
		$sql = "SELECT * FROM post WHERE idpost = $idpagina";
		$request = $con->select($sql);
		return $request;
	}

	function getPageRout(string $ruta){
		require_once("Libraries/Core/Mysql.php");
		$con = new Mysql();
		$sql = "SELECT * FROM post WHERE ruta = '$ruta' AND status != 0";
		$request = $con->select($sql);
		if(!empty($request)){
			$request['portada'] = $request['portada'] != "" ? media()."images/uploads/".$request['portada'] : "";
		}
		return $request;
	}

	// Funcion para traer las columnas de la tabla inventario
	function getColumns (){
		require_once("Libraries/Core/Mysql.php");
		$con = new Mysql();
		$sql = "SHOW COLUMNS FROM inventario";
		$request = $con->select_all($sql);
		return $request;
	}

	function viewPage(int $idpagina){
		require_once("Libraries/Core/Mysql.php");
		$con = new Mysql();
		$sql = "SELECT * FROM post WHERE idpost = $idpagina";
		$request = $con->select($sql);
		if( ($request['status'] == 2 AND isset($_SESSION['permisosMod']) AND $_SESSION['permisosMod']['u'] == true) OR $request['status'] == 1 ){
			return true;
		}else{
			return false;
		}
	}

?>