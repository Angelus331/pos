
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h2 class="mt-4"> <?php echo $titulo; ?></h2>
            <?php \Config\Services::validation()->listErrors(); ?>
            <div class="card mb-4">
            </div>
            <form method="POST" action="<?php echo base_url(); ?>/productos/actualizar" autocomplete="off">
            <?php csrf_field(); ?>

            <input type="hidden" id="id" name="id" value="<?php echo $productos['id']; ?>"/>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Codigo  </label>
                            <input class="form-control" id="codigo" name="codigo" type="text" value="<?php echo $productos['codigo']; ?>" autofocus required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Nombre </label>
                            <input class="form-control" id="nombre" name="nombre" type="text" value="<?php echo $productos['nombre']; ?>" required/>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Unidad  </label>
                            <select class="form-control" id="id_unidad" name="id_unidad" required>
                                <option value=""> Selecionar Unidad</option>
                                <?php foreach($unidades as $unidad){?>
                                    <option value="<?php echo $unidad['id'] ?>" <?php if($unidad['id'] == $productos['id_unidad']) { echo 'selected'; }?>> <?php echo $unidad['nombre'] ?> </option>
                                <?php }  ?>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Categorias </label>
                            <select class="form-control" id="id_categoria" name="id_categoria" required>
                                <option value=""> Selecionar Categoria</option>
                                <?php foreach($categorias as $categoria){?>
                                    <option value="<?php echo $categoria['id'] ?>" <?php if($categoria['id'] == $productos['id_categoria']) { echo 'selected';} ?> > <?php echo $categoria['nombre'] ?> </option>
                                <?php }  ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Precio Venta  </label>
                            <input class="form-control" id="precios_venta" name="precios_venta" type="text" value="<?php echo $productos['precios_venta']; ?>" required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Precio Compras </label>
                            <input class="form-control" id="precios_compra" name="precios_compra"  value="<?php echo $productos['precios_compra']; ?>" type="text" required/>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <label> Stock Minimo  </label>
                            <input class="form-control" id="stock_minimo" name="stock_minimo" type="text" value="<?php echo $productos['stock_minimo']; ?>" required/>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label> Es inventariable </label>
                            <select id="inventariable" name="inventariable" class="form-control">
                                <option value="1" <?php if($productos['inventariable'] == 1) { echo 'selected';} ?> > Si </option>
                                <option value="0" <?php if($productos['inventariable'] == 0) { echo 'selected'; }?>> No </option>
                            </select>
                        </div>
                    </div>
                </div>
            <div class="card mb-4">
            </div>
                <a href="<?php echo base_url();?>/productos" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
                    
            </form>

        </div>
    </main>