<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <h2 class="mt-4"><?= esc($titulo) ?></h2>

            <p><b>Venta #:</b> <?= $venta['id'] ?></p>
            <p><b>Vendedor:</b> <?= $venta['nombre'] ?></p>
            <p><b>Fecha:</b> <?= $venta['fecha'] ?></p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($detalle as $d): ?>
                        <tr>
                            <td><?= $d['nombre'] ?></td>
                            <td><?= $d['cantidad'] ?></td>
                            <td>S/ <?= number_format($d['precio'], 2) ?></td>
                            <td>S/ <?= number_format($d['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

            <h4 class="text-end">
                TOTAL: S/ <?= number_format($venta['total'], 2) ?>
            </h4>

            <a href="<?= base_url('ventas/listado') ?>" class="btn btn-secondary">
                Volver
            </a>

        </div>
    </main>
</div>