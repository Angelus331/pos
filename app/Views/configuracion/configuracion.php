<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <div class="card mb-4">
            </div>

                <?php \Config\Services::validation()->listErrors(); ?>
            <form method="POST" action="<?php echo base_url(); ?>/configuracion/actualizar" autocomplete="off">
            <?php csrf_field(); ?>
                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Nombre de la tienda </label>
                            <input class="form-control" id="tienda_nombre" name="tienda_nombre" type="text" value="<?php echo $nombre['valor']; ?>" autofocus required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> RFC </label>
                            <input class="form-control" id="tienda_rfc" name="tienda_rfc" type="text" value="<?php echo $rfc['valor']; ?>"required/>
                        </div>
                    </div>
                </div>
            <div class="mb-4"> </div>

                <div class="form-group">
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <label> Telefono de la tienda </label>
                                <input class="form-control" id="tienda_telefono" name="tienda_telefono" type="text" value="<?php echo $telefono['valor']; ?>" required/>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label> Email de la tienda </label>
                                <input class="form-control" id="tienda_email" name="tienda_email" type="text" value="<?php echo $email['valor']; ?>"required/>
                            </div>
                        </div>
                    </div>
                <div class="mb-4"></div>
    
                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Direccion de la tienda </label>
                            <textarea class="form-control" id="tienda_direccion" name="tienda_direccion"  required> <?php echo $direccion['valor']; ?></textarea>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Leyenda del Ticket </label>
                            <textarea class="form-control" id="ticket_leyenda" name="ticket_leyenda"  required> <?php echo $leyenda['valor']; ?> </textarea>
                        </div>
                    </div>
                </div>
            <div class="mb-4"></div>

                <a href="<?php echo base_url();?>/configuracion" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>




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
