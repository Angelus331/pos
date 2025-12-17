<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <?= \Config\Services::validation()->listErrors() ?>
            <div class="card mb-4">
            </div>
            <form method="POST" action="<?php echo base_url(); ?>/usuarios/actualizar_password" autocomplete="off">

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Usuario </label>
                            <input class="form-control" id="usuario" name="usuario" type="text" value="<?php echo $usuario['usuario']; ?>"  disabled/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Nombre </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" value="<?php echo $usuario['usuario']; ?>"  disabled/>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Contraseña </label>
                            <input class="form-control" id="password" name="password" type="text" required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Confirmar Contraseña </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" required/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-4"></div>
                <a href="<?php echo base_url();?>/usuarios" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>

        </div>
    </main>