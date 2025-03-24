<?php

const URLSKYDROPX = "https://sb-pro.skydropx.com";
// const URLSKYDROPX = "https://api-demo.skydropx.com";

// ! LIVE SKYDROPX   
// const URLSKYDROPX = "https://pro.skydropx.com";

// ! TOKEN DE API ENVIO DE PAQUETES REAL
const LLAVE = "W2sgCvoEWMRVVofu3K1SPdTaxTxSlr5cKXJv-kfynIg";
const LLAVESECRETA = "nZNgOGWkjggstGNtiFJORd-N_HO7kg92-pAHY-3iWNw";

function getTokenSkyprodx(){
    $envio = curl_init(URLSKYDROPX."/api/v1/oauth/token");
    curl_setopt($envio, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($envio, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($envio, CURLOPT_USERPWD, LLAVE.":".LLAVESECRETA);
    curl_setopt($envio, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
    
    $result = curl_exec($envio);
    curl_close($envio);

    echo "<pre>Respuesta RAW TOKEN:<br>";
    print_r($result);
    echo "</pre>";

    $objData = json_decode($result);

    // Validar si trae token o error
    if(isset($objData->access_token)){
        return $objData->access_token;
    } else {
        echo "<pre>Error obteniendo token:<br>";
        print_r($objData);
        echo "</pre>";
        return false;
    }
}


// function getOrdenesSkydropx(){
//     $token = getTokenSkyprodx(); // Obtener el token

//     if(!$token){
//         echo "No se pudo obtener token, no se puede continuar.";
//         return false;
//     }

//     $orden = curl_init(URLSKYDROPX."/api/v1/orders");
//     curl_setopt($orden, CURLOPT_SSL_VERIFYPEER, FALSE);
//     curl_setopt($orden, CURLOPT_RETURNTRANSFER, TRUE);

//     // AQUÍ es donde agregamos el token en el Header
//     curl_setopt($orden, CURLOPT_HTTPHEADER, array(
//         "Authorization: Bearer " . $token,
//         "Content-Type: application/json"
//     ));

//     $result = curl_exec($orden);
//     $err = curl_error($orden);
//     curl_close($orden);

//     if($err){
//         echo "CURL Error #: " . $err;
//         return false;
//     } else {
//         // Aquí simplemente mostramos la lista de órdenes
//         $objData = json_decode($result, true);
//         echo "<pre>";
//         print_r($objData);
//         echo "</pre>";
//         return $objData;
//     }
// }

// function getDetalleOrdenSkydropx($orderId){
//     $token = getTokenSkyprodx(); // Obtener token
//     if(!$token){
//         echo "No se pudo obtener token.";
//         return false;
//     }

//     $orden = curl_init(URLSKYDROPX."/api/v1/orders/".$orderId);
//     curl_setopt($orden, CURLOPT_SSL_VERIFYPEER, FALSE);
//     curl_setopt($orden, CURLOPT_RETURNTRANSFER, TRUE);
//     curl_setopt($orden, CURLOPT_HTTPHEADER, array(
//         "Authorization: Bearer " . $token,
//         "Content-Type: application/json"
//     ));

//     $result = curl_exec($orden);
//     $err = curl_error($orden);
//     curl_close($orden);

//     if($err){
//         echo "CURL Error #: " . $err;
//         return false;
//     } else {
//         $objData = json_decode($result, true);
//         echo "<pre>";
//         echo "Detalle de la orden:<br>";
//         print_r($objData);
//         echo "</pre>";
//         return $objData;
//     }
// }

// Probar función

$token = getTokenSkyprodx();
echo "Token obtenido: " . $token;


// echo "Ordenes: " . $ordenes;
// getOrdenesSkydropx();

// getDetalleOrdenSkydropx(1);

// ! CREAR ORDEN



// function crearOrdenSkydropx($data){
//     $token = getTokenSkyprodx();
//     if(!$token){
//         echo "No se pudo obtener token.";
//         return false;
//     }

//     $orden = curl_init(URLSKYDROPX."/api/v1/orders/");
//     curl_setopt($orden, CURLOPT_SSL_VERIFYPEER, FALSE);
//     curl_setopt($orden, CURLOPT_RETURNTRANSFER, TRUE);
//     curl_setopt($orden, CURLOPT_POST, TRUE);
//     curl_setopt($orden, CURLOPT_HTTPHEADER, array(
//         "Authorization: Bearer " . $token,
//         "Content-Type: application/json"
//     ));
//     curl_setopt($orden, CURLOPT_POSTFIELDS, json_encode($data));

//     $result = curl_exec($orden);
//     $http_code = curl_getinfo($orden, CURLINFO_HTTP_CODE);
//     curl_close($orden);

//     // Mostrar todo tal cual llega
//     echo "<pre>HTTP CODE: " . $http_code . "<br>";
//     echo "Respuesta RAW completa:<br>";
//     print_r($result);
//     echo "</pre>";

//     $objData = json_decode($result, true);

//     if(isset($objData['data']['id'])){
//         return $objData['data']['id'];
//     } else {
//         echo "<pre>Error creando orden detallado:<br>";
//         if(isset($objData['errors'])){
//             print_r($objData['errors']);
//         } else {
//             print_r($objData); // Mostrar todo aunque no tenga errors
//         }
//         echo "</pre>";
//         return false;
// }


// }


// $datosOrden = [
//     "data" => [
//         "type" => "orders",
//         "attributes" => [
//             "external_order_id" => "PEDIDO1", // Tu referencia
//             "shipping_method" => "standard", // Puede variar (opcional)
//             "items" => [
//                 [
//                     "name" => "Producto 1",
//                     "quantity" => 1,
//                     "price" => 150.50,
//                     "weight" => 2,
//                     "height" => 10,
//                     "width" => 10,
//                     "length" => 10
//                 ]
//             ],
//             "address_from" => [
//                 "country_code" => "mx",
//                 "postal_code" => 64000,
//                 "area_level1" => "Nuevo León",
//                 "area_level2" => "Monterrey",
//                 "area_level3" => "Centro",
//                 "street1" => "Padre Raymundo Jardón 925",
//                 "apartment_number" => "3A",
//                 "reference" => "Casa Roja",
//                 "name" => "Homero Simpson",
//                 "company" => "Mi Tienda",
//                 "phone" => "5555555555",
//                 "email" => "homero@example.com"
//             ],
//             "address_to" => [
//                 "country_code" => "mx",
//                 "postal_code" => 11590,
//                 "area_level1" => "Ciudad de México",
//                 "area_level2" => "Miguel Hidalgo",
//                 "area_level3" => "Polanco",
//                 "street1" => "Ejército Nacional 123",
//                 "apartment_number" => "2B",
//                 "reference" => "Oficina azul",
//                 "name" => "Bart Simpson",
//                 "company" => "Cliente Y",
//                 "phone" => "5555555555",
//                 "email" => "bart@example.com"
//             ],
//             "parcel" => [
//                 "weight" => 2,
//                 "height" => 10,
//                 "width" => 10,
//                 "length" => 10
//             ]
//         ]
//     ]
// ];


function crearOrdenSkydropxPro($data){
    $token = getTokenSkyprodx();
    if(!$token){
        echo "No se pudo obtener token.";
        return false;
    }

    $orden = curl_init(URLSKYDROPX."/api/v1/orders/");
    curl_setopt($orden, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($orden, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($orden, CURLOPT_POST, TRUE);
    curl_setopt($orden, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer " . $token,
        "Content-Type: application/json"
    ));
    curl_setopt($orden, CURLOPT_POSTFIELDS, json_encode($data));

    $result = curl_exec($orden);
    $http_code = curl_getinfo($orden, CURLINFO_HTTP_CODE);
    curl_close($orden);

    echo "<pre>HTTP CODE: " . $http_code . "<br>";
    echo "Respuesta completa:<br>";
    print_r($result);
    echo "</pre>";

    $objData = json_decode($result, true);

    if(isset($objData['data']['id'])){
        echo "Orden creada con ID: " . $objData['data']['id'];
        return $objData['data']['id'];
    } else {
        echo "Error creando orden:";
        print_r($objData);
        return false;
    }
}

// $datosOrden = [
//     "order" => [
//         "reference" => "188",
//         "reference_number" => "188-5455445-33334433",
//         "payment_status" => "paid",
//         "total_price" => "57.00",
//         "merchant_store_id" => "139539AS",
//         "headquarter_id" => "468b8926-8e9d-4a62-baed-0cab7a3125f5",
//         "platform" => "Shopify",
//         "package_type" => "4G",
//         "parcels" => [
//             [
//                 "weight" => 10,
//                 "length" => 10,
//                 "width" => 10,
//                 "height" => 10,
//                 "quantity" => 1,
//                 "dimension_unit" => "CM",
//                 "mass_unit" => "KG",
//                 "package_type" => "7H1",
//                 "consignment_note" => "24121500"
//             ]
//         ],
//         "products" => [
//             [
//                 "name" => "Bicicleta",
//                 "hs_code" => "9560.63",
//                 "sku" => "BIC-001",
//                 "price" => "57.00",
//                 "quantity" => 1,
//                 "weight" => 10,
//                 "height" => 10,
//                 "length" => 10,
//                 "width" => 10
//             ]
//         ],
//         "shipper_address" => [
//             "address" => "Vía Industrial",
//             "internal_number" => "100",
//             "reference" => "Planta nuclear",
//             "sector" => "Asarco",
//             "city" => "Monterrey",
//             "state" => "Nuevo León",
//             "postal_code" => "64550",
//             "country" => "MX",
//             "person_name" => "Homero Simpson",
//             "company" => "Inversiones Burns S.A.",
//             "phone" => "4434434444",
//             "email" => "homero@burns.com"
//         ],
//         "recipient_address" => [
//             "address" => "Avenida Siempre Viva",
//             "internal_number" => "742",
//             "reference" => "Casa color durazno",
//             "sector" => "La Finca",
//             "city" => "Monterrey",
//             "state" => "Nuevo León",
//             "postal_code" => "64000",
//             "country" => "MX",
//             "person_name" => "Bart Simpson",
//             "company" => "Casa Bart S.A.",
//             "phone" => "4434434444",
//             "email" => "bart@simpson.com"
//         ]
//     ]
// ];

$datosOrden = [
    "order" => [
        "reference" => "188",
        "reference_number" => "188-5455445-33334433",
        "payment_status" => "paid",
        "total_price" => "57.00",
        "merchant_store_id" => "139539AS",
        "headquarter_id" => "468b8926-8e9d-4a62-baed-0cab7a3125f5",
        "platform" => "Shopify",
        "package_type" => "4G",
        "parcels" => [
            [
                "weight" => 10,
                "length" => 10,
                "width" => 10,
                "height" => 10,
                "quantity" => 1,
                "dimension_unit" => "CM",
                "mass_unit" => "KG",
                "package_type" => "7H1",
                "consignment_note" => "24121500"
            ]
        ],
        "products" => [
            [
                "name" => "Bicicleta",
                "hs_code" => "9560.63",
                "sku" => "BIC-001",
                "price" => "57.00",
                "quantity" => 1,
                "weight" => 10,
                "height" => 10,
                "length" => 10,
                "width" => 10
            ]
        ],
        "shipper_address" => [
            "address" => "Vía Industrial",
            "internal_number" => "100",
            "reference" => "Planta nuclear",
            "sector" => "Asarco",
            "city" => "Monterrey",
            "state" => "Nuevo León",
            "postal_code" => "64550",
            "country" => "MX",
            "person_name" => "Homero Simpson",
            "company" => "Inversiones Montgomery Burns S.A.S de C.V.",
            "phone" => "4434434444",
            "email" => "homero@burns.com"
        ],
        "recipient_address" => [
            "address" => "Avenida Siempre Viva",
            "internal_number" => "742",
            "reference" => "Casa color durazno.",
            "sector" => "La Finca",
            "city" => "Monterrey",
            "state" => "Nuevo León",
            "postal_code" => "64000",
            "country" => "MX",
            "person_name" => "Bart Simpson",
            "company" => "Casa de Bart S.A.S de C.V.",
            "phone" => "4434434444",
            "email" => "bart@simpson.com"
        ]
    ]
];


crearOrdenSkydropxPro($datosOrden);


// Llamada para crear orden
// crearOrdenSkydropx($datosOrden);


// ! COTIZACION DE ENVIO
// $cotizacion = curl_init('https://sb-pro.skydropx.com/api/v1/quotations');


function cotizarEnvioSkydropx($order_id){
    $token = getTokenSkyprodx(); // Obtener token
    if(!$token){
        echo "No se pudo obtener token.";
        return;
    }

    $data = [
        "quotation" => [
            "order_id" => $order_id,
            "address_from" => [
                "country_code" => "mx",
                "postal_code" => 64000,
                "area_level1" => "Nuevo León",
                "area_level2" => "Monterrey",
                "area_level3" => "Monterrey Centro",
                "street1" => "Padre Raymundo Jardón 925",
                "apartment_number" => "3a",
                "reference" => "Casa roja",
                "name" => "Homero Simpson",
                "company" => "Skydropx",
                "phone" => 8100998879,
                "email" => "homero.simpson@gmail.com"
            ],
            "address_to" => [
                "country_code" => "mx",
                "postal_code" => 64000,
                "area_level1" => "Nuevo León",
                "area_level2" => "Monterrey",
                "area_level3" => "Monterrey Centro",
                "street1" => "Padre Raymundo Jardón 925",
                "apartment_number" => "3a",
                "reference" => "Casa azul",
                "name" => "Bart Simpson",
                "company" => "Skydropx",
                "phone" => 8223651143,
                "email" => "bart.simpson@gmail.com"
            ],
            "parcel" => [
                "length" => 5,
                "width" => 8,
                "height" => 5,
                "weight" => 2
            ],
            "requested_carriers" => [
                "fedex",
                "dhl"
            ]
        ]
    ];

    $cotizacion = curl_init(URLSKYDROPX.'/api/v1/quotations');
    curl_setopt($cotizacion, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($cotizacion, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($cotizacion, CURLOPT_POST, TRUE);
    curl_setopt($cotizacion, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer " . $token,
        "Content-Type: application/json"
    ));

    curl_setopt($cotizacion, CURLOPT_POSTFIELDS, json_encode($data));

    $result = curl_exec($cotizacion);
    $err = curl_error($cotizacion);
    curl_close($cotizacion);

    echo "<pre>";
    if($err){
        echo "CURL Error #: " . $err;
    } else {
        echo "Respuesta:<br>";
        print_r($result);
    }
    echo "</pre>";
}

// $order_id = crearOrdenSkydropx($datosOrden);
$order_id = crearOrdenSkydropxPro($datosOrden);


if($order_id){
    // Ejecutar cotización con el order_id recién generado
    cotizarEnvioSkydropx($order_id);
} else {
    echo "No se pudo crear la orden.";
}
?>
