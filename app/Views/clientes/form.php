<?php
    include 'header.php';
?>
<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card login-card p-4">

        <h2 class="text-center mb-4">Iniciar Sesión</h2>

        <form action="<?= base_url('login') ?>" method="post">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input
                    type="text"
                    class="form-control"
                    id="usuario"
                    name="usuario"
                    placeholder="Ingrese su usuario"
                    required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Iniciar sesión
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>