<?php

// $apiUrl = "https://staging-app.enviosperros.com/api/v2/";
// $apiUrl = "https://staging-app.enviosperros.com/api/v2/shipping/rates";
// $token = "LLvJyC7JS9IAi84XamBNiNkfXORx4AIlOwsiwjI1DCOJqeHeNMba3cF4wpu6"; // Cambia por tu token

// $ch = curl_init($apiUrl);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     "Authorization: Bearer $token",
//     "Accept: application/json"
// ]);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// $response = curl_exec($ch);

// if(curl_errno($ch)){
//     echo 'Error: ' . curl_error($ch);
// } else {
//     echo '<pre>';
//     print_r(json_decode($response, true));
//     echo '</pre>';
// }

// curl_close($ch);

$apiUrl = "https://staging-app.enviosperros.com/api/v2/shipping/rates";
$token = "Jy9YRghZAP6FxkhNFemICeKTTMbdUeivwlsWGt18"; 

// Datos obligatorios para cotizar (ejemplo básico)
$data = [
    "depth" => 30,
    "width" => 30,
    "height" => 30,
    "weight" => 5,
    "origin" => [
        "codePostal" => "03020" // CP de origen (Ciudad de México por ejemplo)
    ],
    "destination" => [
        "codePostal" => "64000" // CP de destino (Monterrey por ejemplo)
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Content-Type: application/json",
    "Accept: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    echo "HTTP Status: $httpcode<br>";
    echo "<pre>";
    print_r(json_decode($response, true));
    echo "</pre>";
}

curl_close($ch);

?>
