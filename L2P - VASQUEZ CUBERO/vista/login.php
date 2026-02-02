<?php include __DIR__ . '/layout/header.php'; ?>
<div class="container mt-5 text-center">
    <div class="row w-100 justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Inicio de sesion</h2>
                    <form action="index.php?accion=procesarLogin" method="post">                    
                    <div class="mb-3">
                        <label class="form-label">Usuario:</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña:</label>
                        <input type="text" name="clave" class="form-control" required>
                    </div>
                    <div class="d-grid gasp-2 mb-3">
                        <button type=="submit" class="btn btn-success">Ingresar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>