
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <?php \Config\Services::validation()->listErrors(); ?>
            <div class="card mb-4">
            </div>
            <form method="POST" action="<?php echo base_url(); ?>/clientes/actualizar" autocomplete="off">
            <?php csrf_field(); ?>

            <input type="hidden" id="id" name="id" value="<?php echo $clientes['id']; ?>"/>

                                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Nombre  </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" autofocus required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Direccion </label>
                            <input class="form-control" id="direccion" name="direccion" type="text" required/>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Telefono  </label>
                            <input class="form-control" id="telefono" name="telefono" type="text" autofocus required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Correo </label>
                            <input class="form-control" id="correo" name="correo" type="text" required/>
                        </div>
                    </div>
                </div>
            <div class="card mb-4">
            </div>
                <a href="<?php echo base_url();?>/clientes" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>

        </div>
    </main>