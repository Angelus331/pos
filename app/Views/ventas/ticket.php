<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px;
        }

        .total {
            font-weight: bold;
        }

        hr {
            border: none;
            border-top: 1px dashed #000;
        }
    </style>
</head>

<body>

    <h3>AMOGOS STORE</h3>
    <p style="text-align:center">
        RUC: 12345678901<br>
        Av. Siempre Viva 742<br>
    </p>

    <hr>

    <p>
        Venta #: <?= $venta['id'] ?><br>
        Fecha: <?= $venta['fecha'] ?><br>
        Vendedor: <?= $venta['nombre'] ?>
    </p>

    <hr>

    <table>
        <?php foreach ($detalle as $d): ?>
            <tr>
                <td><?= $d['nombre'] ?></td>
                <td>x<?= $d['cantidad'] ?></td>
                <td>S/<?= number_format($d['subtotal'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <p class="total">
        TOTAL: S/ <?= number_format($venta['total'], 2) ?>
    </p>

    <p style="text-align:center">
        ¡Gracias por su compra!
    </p>

</body>

</html>