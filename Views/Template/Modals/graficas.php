<?php
    if($grafica = "tipoPagoMes"){
        $pagosMes = $data
?>
<script>
    Highcharts.chart('pagosMesA', {
        chart: {
            type: 'pie'
        },
        title: {
            text: 'Ventas por tipo pago, <?= $pagosMes['mes'].' '.$pagosMes['fechaA'] ?>'
        },
        tooltip: {
            valueSuffix: '%'
        },
        subtitle: {
            text:
            'Source:<a href="https://www.mdpi.com/2072-6643/11/3/684/htm" target="_default">MDPI</a>'
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: [{
                    enabled: true,
                    distance: 20
                }, {
                    enabled: true,
                    distance: -40,
                    format: '{point.percentage:.1f}%',
                    style: {
                        fontSize: '1.2em',
                        textOutline: 'none',
                        opacity: 0.7
                    },
                    filter: {
                        operator: '>',
                        property: 'percentage',
                        value: 10
                    }
                }]
            }
        },
        series: [
            {
                name: 'Percentage',
                colorByPoint: true,
                data: [
                    <?php 
                    foreach($pagosMes['tipospago'] as $pagos){
                        echo "{name:'".$pagos['tipopago']."',y:".$pagos['total']."},";
                    }
                    ?>
                ]
            }
        ]
    });
</script>
<?php } ?>

<?php
    if($grafica = "ventasMes"){
        $ventasMes = $data
?>
<script>
    
    Highcharts.chart('graficaMes', {
        chart: {
            type: 'line'
        },
        title: {
            text: 'Ventas de <?= $ventasMes['mes'].' '.$ventasMes['fechaA'] ?>'
        },
        subtitle: {
            text: 'Total Ventas <?= SMONEY.', '.formatMoney($ventasMes['total']); ?>'
        },
        xAxis: {
            categories: [
                <?php
                foreach($ventasMes['ventas'] as $dia){
                    echo $dia['dia'].",";
                }
                ?>
            ]
        },
        yAxis: {
            title: {
                text: ''
            }
        },
        plotOptions: {
            line: {
                dataLabels: {
                    enabled: true
                },
                enableMouseTracking: false
            }
        },
        series: [{
            name: '',
            data: [
                <?php
                foreach($ventasMes['ventas'] as $dia){
                    echo $dia['total'].",";
                }
                ?>
            ]
        }]
    });

</script>
<?php } ?>

<?php
    if($grafica = "ventasA"){
        $ventasA = $data
?>
<script>
    
  Highcharts.chart('graficaA', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Ventas del año <?= $ventasA['fechaA'] ?>'
      },
      subtitle: {
          text: 'Estadistica de ventas por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              autoRotation: [-45, -90],
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Population in 2021: <b>{point.y:.1f} millions</b>'
      },
      series: [{
          name: 'Population',
          data: [
            <?php
              foreach($ventasA['meses'] as $meses) { 
                echo "['".$meses['mes']."',".$meses['venta']."],";
              }
            ?>
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              inside: true,
              verticalAlign: 'top',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });

</script>
<?php } ?>