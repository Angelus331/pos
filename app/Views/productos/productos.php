<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <div class="card mb-4">
            </div>

            <div>
                <p>
                    <a href="<?php echo base_url(); ?>/productos/nuevo" class="btn btn-info"> Agregar </a>
                    <a href="<?php echo base_url(); ?>/productos/eliminados" class="btn btn-warning"> Eliminados </a>

                </p>
            </div>

                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Codigo</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Existencias</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($datos as $dato) {?>
                                <tr>
                                    <td> <?php echo $dato['id']; ?> </td>
                                    <td> <?php echo $dato['codigo']; ?></td>
                                    <td> <?php echo $dato['nombre']; ?></td>
                                    <td> <?php echo $dato['precios_venta']; ?></td>
                                    <td> <?php echo $dato['existencias']; ?></td>
                                    <td> <a href="<?php echo base_url().'/productos/editar/'. $dato['id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a></td>

                                    <td>
                                        <a href="#"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-confirma"
                                        data-href="<?= base_url('productos/eliminar/'.$dato['id']) ?>"
                                        title="Eliminar Registro"
                                        class="btn btn-danger btn-sm btn-eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>
        </div>
    </main>

    <div class="modal fade" id="modal-confirma" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">ELIMINAR REGISTRO</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p>¿Estás seguro de eliminar este registro?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ahí nomás</button>
            <a href="#" id="btn-confirmar" class="btn btn-danger btn-ok"> Sí</a>
        </div>

        </div>
    </div>
    </div>
