<?php $usser_session = session(); 

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Sistema de Ventas - by Angelus</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet">
</head>

<body class="bg-primary">

    <?php print_r($usser_session->nombre); ?>

<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header text-center">
                                <h3 class="font-weight-light my-3">
                                    <i class="fas fa-user-lock me-2"></i> Iniciar Sesión
                                </h3>
                            </div>

                            <div class="card-body">

                                <?php if(isset($validation)) {?>
                                                    <div class="alert alert-danger">
                                                        <?php echo $validation->listErrors(); ?>
                                                    </div>
                                                <?php } ?>

                                                <?php if(isset($error)) {?>
                                                    <div class="alert alert-danger">
                                                        <?php echo $error; ?>
                                                    </div>
                                                <?php } ?>

                                <!-- FORMULARIO -->
                                <form method="POST" action="<?= base_url('usuarios/valida') ?>" autocomplete="off">

                                    <div class="form-floating mb-3">
                                        <input class="form-control"
                                               id="usuario"
                                               name="usuario"
                                               type="text"
                                               placeholder="Usuario"
                                               value="<?= old('usuario') ?>"
                                               required>
                                        <label for="usuario">Nombre de Usuario</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input class="form-control"
                                               id="password"
                                               name="password"
                                               type="password"
                                               placeholder="Contraseña"
                                               required>
                                        <label for="password">Contraseña</label>
                                    </div>

                                    <div class="d-grid mt-4">
                                        <button class="btn btn-primary btn-lg" type="submit">
                                            <i class="fas fa-sign-in-alt me-2"></i> Ingresar
                                        </button>
                                    </div>

                                </form>
                            </div>

                            <div class="card-footer text-center py-3">
                                <div class="small text-muted">
                                    &copy; Amogos Corporate <?= date('Y') ?>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>
        <script src="<?php echo base_url(); ?>/js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
            crossorigin="anonymous"></script>
        <script src="<?php echo base_url(); ?>/js/datatables-simple-demo.js"></script>

</body>
</html>
