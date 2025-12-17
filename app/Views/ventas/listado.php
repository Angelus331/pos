<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <h2 class="mt-4"><?= esc($titulo) ?></h2>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Vendedor</th>
                        <th>Total</th>
                        <th>Acciones</th>
                        <th>Imprimir</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td><?= $v['id'] ?></td>
                            <td><?= $v['fecha'] ?></td>
                            <td><?= $v['nombre'] ?></td>
                            <td>S/ <?= number_format($v['total'], 2) ?></td>
                            <td>
                                <a href="<?= base_url('ventas/ver/' . $v['id']) ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                            <td>
                                 <a href="<?= base_url('ventas/ticket/'.$v['id']) ?>"
                                    target="_blank"
                                    class="btn btn-danger btn-sm"
                                    title="Imprimir Ticket">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

            <a href="<?= base_url('ventas') ?>" class="btn btn-primary">
                Nueva Venta
            </a>
            <a href="#"
                data-bs-toggle="modal"
                data-bs-target="#modal-exportar"
                data-href="<?= base_url('ventas/exportarExcel') ?>"
                class="btn btn-success btn-exportar">
                    <i class="fas fa-file-excel"></i> Exportar Excel
            </a>

        </div>
    </main>
</div>


<div class="modal fade" id="modal-exportar" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">EXPORTAR A EXCEL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>¿Deseas exportar el reporte de ventas a Excel?</p>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancelar
                </button>

                <a href="#"
                   id="btn-confirmar-exportar"
                   class="btn btn-success">
                    Sí, exportar
                </a>
            </div>

        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('modal-exportar');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-href');

        const confirmarBtn = document.getElementById('btn-confirmar-exportar');
        confirmarBtn.setAttribute('href', url);
    });

});
</script>
