<?php
    require_once 'includes/database/conexion.php';
    require_once 'backend/productos/select.php';
    $productos = obtenerProductos($conexion);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajo con Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> 
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1>LIMON ALMACENES</h1>
        </div>
        <div class="list">
            <ul>
                <li>Tutorial de html 5</li>
                <li>Tutorial</li>
                <li>Tutorial1</li>
            </ul>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="article">

        <div class="boton">
            <button type="button" data-bs-toggle="modal" data-bs-target="#modalRegistro" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Registrar producto
            </button>
        </div>

        <?php if(count($productos) > 0): ?>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th scope="col">Clave producto</th>
                    <th scope="col">Nombre Producto</th>
                    <th scope="col">Costo Producto</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">Actualizar</th>
                    <th scope="col">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['claveproducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['precioProducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                    <td>
                        <!-- ✅ Sin data-bs-toggle, el JS maneja la apertura -->
                        <button class="btn btn-sm btn-warning btn-actualizar"
                            data-id="<?php echo $producto['claveproducto']; ?>"
                            data-nombre="<?php echo htmlspecialchars($producto['nombreProducto']); ?>"
                            data-precio="<?php echo $producto['precioProducto']; ?>"
                            data-descripcion="<?php echo htmlspecialchars($producto['descripcion']); ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-danger btn-eliminar"
                            data-id="<?php echo $producto['claveproducto']; ?>"
                            data-nombre="<?php echo htmlspecialchars($producto['nombreProducto']); ?>">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-info">No hay informacion de los productos</div>
        <?php endif; ?>

    </div>

    <!-- MODAL DE REGISTRO -->
    <div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalRegistroLabel">
                        <i class="bi bi-box-seam me-2"></i>Registrar Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="mensajeRespuesta"></div>
                    <form id="insertarDatos">
                        <div class="mb-3">
                            <label for="claveProducto" class="form-label">Clave Producto</label>
                            <input type="text" class="form-control" id="claveProducto" name="claveproducto" placeholder="Ej: PROD001" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombreProducto" class="form-label">Nombre Producto</label>
                            <input type="text" class="form-control" id="nombreProducto" name="nombreProducto" placeholder="Ej: Arroz" required>
                        </div>
                        <div class="mb-3">
                            <label for="precioProducto" class="form-label">Precio Producto</label>
                            <input type="number" step="0.01" class="form-control" id="precioProducto" name="precioProducto" placeholder="Ej: 25.50" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Describe el producto..."></textarea>
                        </div>
                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ACTUALIZAR -->
    <div class="modal fade" id="modalActualizar" tabindex="-1" aria-labelledby="modalActualizarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalActualizarLabel">
                        <i class="bi bi-pencil-square me-2"></i>Actualizar Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="mensajeActualizar"></div>
                    <form id="actualizarDatos">
                        <!-- ✅ IDs únicos con prefijo "edit" -->
                        <input type="hidden" id="actualizarClave" name="claveproducto">
                        <div class="mb-3">
                            <label for="editNombre" class="form-label">Nombre Producto</label>
                            <input type="text" class="form-control" id="actualizarNombre" name="nombreProducto" required>
                        </div>
                        <div class="mb-3">
                            <label for="editPrecio" class="form-label">Precio Producto</label>
                            <input type="number" step="0.01" class="form-control" id="actualizarPrecio" name="precioProducto" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDescripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="actualizarDescripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-floppy me-1"></i> Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ELIMINAR -->
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalEliminarLabel">
                        <i class="bi bi-trash3 me-2"></i>Eliminar Producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="mensajeEliminar"></div>
                    <p>¿Estás seguro que deseas eliminar el producto:</p>
                    <!-- Aquí se mostrará el nombre del producto -->
                    <p class="fw-bold" id="nombreEliminar"></p>
                    <p class="text-muted">Esta acción no se puede deshacer.</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                        <i class="bi bi-trash3 me-1"></i> Sí, eliminar
                    </button>
                </div>

            </div>
        </div>
    </div> <!--Final modal ELIMINAR-->

    <!-- FOOTER -->
    <div class="footer">
        <div>
            <h5>Tiendas limon</h5>
            <p>Todos los productos a un bajo costo</p>
        </div>
        <div>
            <ul>
                <li>Terminos y Condiciones de uso</li>
                <li>Politicas de privacidad</li>
                <li>Preguntas frecuentes</li>
                <li>Condiciones de las promeciones</li>
            </ul>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>

    // ─── REGISTRAR PRODUCTO ───
    document.getElementById('insertarDatos').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const mensajeDiv = document.getElementById('mensajeRespuesta');

        fetch('backend/productos/insert.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                document.getElementById('insertarDatos').reset();
                setTimeout(() => location.reload(), 1500);
            } else {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-x-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
            }
        })
        .catch(error => {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${error}</div>`;
        });
    });

    // ─── ABRIR MODAL ACTUALIZAR CON DATOS ───
    document.querySelectorAll('.btn-actualizar').forEach(btn => {
        btn.addEventListener('click', function () {
            // ✅ Apunta a los ids con prefijo "edit"
            document.getElementById('actualizarClave')       .value = this.dataset.id;
            document.getElementById('actualizarNombre')      .value = this.dataset.nombre;
            document.getElementById('actualizarPrecio')      .value = this.dataset.precio;
            document.getElementById('actualizarDescripcion') .value = this.dataset.descripcion;

            document.getElementById('mensajeActualizar').innerHTML = '';

            const modal = new bootstrap.Modal(document.getElementById('modalActualizar'));
            modal.show();
        });
    });

    // ─── ACTUALIZAR PRODUCTO ───
    document.getElementById('actualizarDatos').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const mensajeDiv = document.getElementById('mensajeActualizar');

        fetch('backend/productos/update.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                setTimeout(() => location.reload(), 1500);
            } else {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-x-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
            }
        })
        .catch(error => {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${error}</div>`;
        });
    });





// ─── ABRIR MODAL ELIMINAR ───
document.querySelectorAll('.btn-eliminar').forEach(btn => {
    btn.addEventListener('click', function () {
        // Guardamos la clave en el botón confirmar para usarla después
        document.getElementById('nombreEliminar').textContent = this.dataset.nombre;
        document.getElementById('btnConfirmarEliminar').dataset.id = this.dataset.id;

        // Limpiamos mensajes anteriores
        document.getElementById('mensajeEliminar').innerHTML = '';

        const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
        modal.show();
    });
});

    // ─── CONFIRMAR ELIMINAR ───
    document.getElementById('btnConfirmarEliminar').addEventListener('click', function () {
        const claveProducto = this.dataset.id;
        const mensajeDiv = document.getElementById('mensajeEliminar');

        const formData = new FormData();
        formData.append('claveproducto', claveProducto);

        fetch('backend/productos/delete.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                setTimeout(() => location.reload(), 1500);
            } else {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-x-circle me-1"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
            }
        })
        .catch(error => {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${error}</div>`;
        });
    });    

</script>
</body>
</html>