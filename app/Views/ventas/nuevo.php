<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <h2 class="mt-4"><?= esc($titulo) ?></h2>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('ventas/guardar') ?>">
                <?= csrf_field() ?>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <td><?= esc($p['nombre']) ?></td>
                                <td class="precio"><?= $p['precios_venta'] ?></td>
                                <td><?= $p['stock_minimo'] ?></td>
                                <td>
                                    <input type="number" name="productos[<?= $p['id'] ?>][cantidad]"
                                        class="form-control cantidad" min="0" max="<?= $p['stock_minimo'] ?>" value="0">
                                    <input type="hidden" name="productos[<?= $p['id'] ?>][id]" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="productos[<?= $p['id'] ?>][precio]"
                                        value="<?= $p['precios_venta'] ?>">
                                </td>
                                <td class="subtotal">0.00</td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>

                <h4 class="text-end">
                    TOTAL: S/ <span id="total">0.00</span>
                </h4>

                <input type="hidden" name="total" id="total_input">
                <a href="<?= base_url('ventas/listado') ?>" class="btn btn-dark mb-3">
                    Ver Ventas</a>
                <a href="<?= base_url('ventas/grafico') ?>" class="btn btn-dark mb-3">
                    Ver Grafico</a>
                <button class="btn btn-success">Finalizar Venta</button>



            </form>
        </div>
    </main>
</div>

<script>
    document.querySelectorAll('.cantidad').forEach(input => {
        input.addEventListener('input', calcular);
    });

    function calcular() {
        let total = 0;

        document.querySelectorAll('tbody tr').forEach(row => {
            let precio = parseFloat(row.querySelector('.precio').innerText);
            let cantidad = parseInt(row.querySelector('.cantidad').value) || 0;
            let subtotal = precio * cantidad;

            row.querySelector('.subtotal').innerText = subtotal.toFixed(2);
            total += subtotal;
        });

        document.getElementById('total').innerText = total.toFixed(2);
        document.getElementById('total_input').value = total.toFixed(2);
    }
</script>