<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <?= \Config\Services::validation()->listErrors() ?>
            <div class="card mb-4">
            </div>
            <form method="POST" action="<?php echo base_url(); ?>/usuarios/actualizar" autocomplete="off">
                
            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Usuario </label>
                            <input class="form-control" id="usuario" name="usuario" type="text" autofocus required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Nombre </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" required/>
                        </div>
                    </div>
                </div>
            <div class="mb-4"></div>

            
             <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Contraseña </label>
                            <input class="form-control" id="password" name="password" type="password" required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Repite contraseña </label>
                            <input class="form-control" id="repassword" name="repassword" type="password" required/>
                        </div>
                    </div>
                </div>
            <div class="mb-4"></div>

            <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Caja  </label>
                            <select class="form-control" id="id_caja" name="id_caja" required>
                                <option value=""> Selecionar Caja</option>
                                <?php foreach($cajas as $caja){?>
                                    <option value="<?php echo $caja['id'] ?>"> <?php echo $caja['nombre'] ?> </option>
                                <?php }  ?>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Roles </label>
                            <select class="form-control" id="id_rol" name="id_rol" required>
                                <option value=""> Selecionar Rol</option>
                                <?php foreach($roles as $rol){?>
                                    <option value="<?php echo $rol['id'] ?>"> <?php echo $rol['nombre'] ?> </option>
                                <?php }  ?>
                            </select>
                        </div>
                    </div>
            </div>
            <div class="mb-4"></div>
                <a href="<?php echo base_url();?>/usuarios" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>

        </div>
    </main>