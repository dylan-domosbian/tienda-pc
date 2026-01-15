<?php 
include 'includes/db.php'; 
include 'includes/header.php'; 

$consulta = "SELECT * FROM productos ORDER BY id DESC";
$resultado = mysqli_query($conexion, $consulta);
?>

<?php if (isset($_GET['status']) && $_GET['status'] == 'ok'): ?>
    <div class="container mt-3">
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm text-center fw-bold" role="alert" style="background-color: var(--celeste-neon); color: #000;">
            ¡Gracias por tu mensaje! Te responderemos a la brevedad.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<main class="container mt-4">
    <div class="row">
        <?php while ($p = mysqli_fetch_assoc($resultado)) { ?>
            <div class="col-12 col-md-4 mb-4">
                <div class="card bg-dark text-white h-100 border-secondary shadow-sm">
                    <div class="img-container p-3">
                        <img src="<?php echo $p['imagen']; ?>" class="card-img-top" alt="<?php echo $p['nombre']; ?>" style="height: 200px; object-fit: contain;">
                    </div>
                    
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <h5 class="card-title"><?php echo $p['nombre']; ?></h5>
                        <div>
                            <p class="card-text text-info fw-bold mb-3 fs-4">
                                $<?php echo number_format($p['precio'], 0, ',', '.'); ?>
                            </p>
                            <button class="btn btn-info w-100 fw-bold agregar-carrito" 
                                    data-id="<?php echo $p['id']; ?>" 
                                    data-nombre="<?php echo $p['nombre']; ?>" 
                                    data-precio="<?php echo $p['precio']; ?>">
                                AGREGAR AL CARRITO
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>