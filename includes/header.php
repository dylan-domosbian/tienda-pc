<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Hardware</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-black mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand text-info fw-bold fs-3" href="index.php">HARDWARE</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="agregar_producto.php">Cargar Producto</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contacto">Contacto</a></li>
            </ul>

            <form class="d-flex align-items-center" action="buscar.php" method="GET">
                <div class="input-group">
                    <input name="q" class="form-control bg-dark text-white border-secondary" type="search" placeholder="Buscar..." required>
                    <button class="btn btn-outline-info" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                
                <button type="button" class="btn btn-info position-relative ms-3 btn-carrito" data-bs-toggle="modal" data-bs-target="#modalCarrito">
                    <i class="bi bi-cart text-white"></i>
                    <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                </button>
            </form>
        </div>
    </div>
</nav>