<?php

$info = $data['info'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orden</title>
    <style type="text/css">
        p{
            font-family: arial; letter-spacing: 1px; color: #7f7f7f; font-size: 12px;
        }
        hr{
            border: 0; border-top: 1px solid #CCC;
        }
        h4{
            font-family: arial; margin: 0;
        }
        table{
            width: 100%; max-width: 600px; margin: 10px auto; border: 1px solid #CCC; border-spacing: 0;
        }
        table tr td, table tr th{
            padding: 5px 10px; font-family: arial; font-size: 12px;
        }
        #detalleOrden tr td{
            border: 1px solid #CCC;
        }
        .table-active{
            background-color: #CCC;
        }
        .text-center{
            text-align: center;
        }
        .text-right{
            text-align: right;
        }
        img{
            width: 140px;
        }
        @media screen and (max-width: 470px) {
            .logo{
                width: 90px;
            }
            p, table tr td, table tr th{
                font-size: 9px;
            }
        }
    </style>
</head>
<body>
    <div class="">
        <br>
        <p class="text-center">Solicitud para cotización de servicio.</p>
        <br>
        <hr>
        <br>
        <table>
            <tr>
                <td width="33%">
                    <img class="logo" src="<?= media(); ?>images/logo.png" alt="Logo">
                </td>
                <td width="33%">
                    <div class="text-center">
                        <h4><strong><?= NOMBRE_EMPRESA ?></strong></h4>
                        <p>
                        <?= DIRECCION ?><br>
                        Teléfono: <?= TELEMPRESA ?><br>
                        Email: <?= EMAIL_EMPRESA ?>
                        </p>
                    </div>
                </td>
                <td width="33%">
                    
                </td>
            </tr>
        </table>
        <table>
            <tr>
                <td width="33%">
                    <div class="text-left">
                        <p>
                            No. Servicio:<br>
                            Tipo de Servicio:<br>
                            Correo del usuario:<br>
                            Dirección del Servicio:<br>
                            Información del Servicio:
                        </p>
                    </div>
                </td>
                <td width="66%">
                    <div class="text-left">
                        <p>
                            <strong><?= $info['id']; ?></strong><br>
                            <?= $info['servicio']; ?><br>
                            <?= $info['correo']; ?> <br>
                            <?= $info['direccion']; ?><br>
                            <?= $info['info']; ?>
                        </p>
                    </div>
                </td>
            </tr>
        </table>
        <div class="text-center">
            <!-- <p>Si tienes preguntas sobre tu pedido, <br>pongase en contacto con nombre, telefono y correo</p> -->
            <!-- <h4>¡Gracias por tu compra!</h4> -->
        </div>
    </div>
</body>
</html>