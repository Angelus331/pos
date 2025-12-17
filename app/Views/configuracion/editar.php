<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <div class="card mb-4">
            </div>
            <form method="POST" action="<?php echo base_url(); ?>/unidades/actualizar" autocomplete="off">
                
            <input type="hidden" value="<?php echo $datos['id']; ?>" name="id" />

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Nombre </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" value="<?php echo $datos['nombre']; ?>"autofocus require/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Nombre corto </label>
                            <input class="form-control" id="nombre_corto" name="nombre_corto" type="text" value="<?php echo $datos['nombre_corto']; ?>" require/>
                        </div>
                    </div>
                </div>
            <div class="card mb-4">
            </div>
                <a href="<?php echo base_url();?>/unidades" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>

        </div>
    </main>