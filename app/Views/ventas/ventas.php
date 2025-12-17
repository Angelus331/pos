<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"><?= $titulo ?></h2>

            <div class="card mb-4"></div>

            <div class="mb-3">
                <a href="<?= base_url('ventas') ?>" class="btn btn-success">
                    <i class="fas fa-cash-register"></i> Nueva Venta
                </a>

                <a href="<?= base_url('ventas/eliminadas') ?>" class="btn btn-warning">
                    <i class="fas fa-ban"></i> Anuladas
                </a>
            </div>

            <table id="datatablesSimple" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Total</th>
                        <th>Ver</th>
                        <th>Anular</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $dato): ?>
                        <tr>
                            <td><?= $dato['id'] ?></td>
                            <td><?= $dato['fecha_alta'] ?></td>
                            <td><?= $dato['nombre_usuario'] ?? '—' ?></td>
                            <td>S/ <?= number_format($dato['total'], 2) ?></td>

                            <td class="text-center">
                                <a href="<?= base_url('ventas/ver/'.$dato['id']) ?>" 
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>

                            <td class="text-center">
                                <a href="#"
                                   data-bs-toggle="modal"
                                   data-bs-target="#modal-confirma"
                                   data-href="<?= base_url('ventas/anular/'.$dato['id']) ?>"
                                   class="btn btn-danger btn-sm btn-eliminar">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
                        <label>Cliente</label>
                            <select name="id_cliente" class="form-control" required>
                                <option value="">Seleccionar cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente['id'] ?>">
                                        <?= esc($cliente['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
        </div>
    </main>

    <div class="modal fade" id="modal-confirma" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">ANULAR VENTA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de anular esta venta?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <a href="#" id="btn-confirmar" class="btn btn-danger">
                        Sí, anular
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
