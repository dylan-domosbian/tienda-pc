<?php
include 'includes/db.php';
include 'includes/header.php';

$busqueda = isset($_GET['q']) ? mysqli_real_escape_string($conexion, $_GET['q']) : '';

$query = "SELECT * FROM productos WHERE nombre LIKE '%$busqueda%' OR categoria LIKE '%$busqueda%' ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);
?>

<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">Resultados para: <span class="text-info">"<?php echo htmlspecialchars($busqueda); ?>"</span></h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver a la tienda</a>
    </div>

    <div class="row">
        <?php if(mysqli_num_rows($resultado) > 0): ?>
            <?php while($p = mysqli_fetch_assoc($resultado)): ?>
                <div class="col-md-3 mb-4">
                    <div class="card bg-dark text-white border-secondary h-100 shadow-sm">
                        <img src="<?php echo $p['imagen']; ?>" class="card-img-top p-3" style="height: 200px; object-fit: contain;" alt="<?php echo $p['nombre']; ?>">

                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <h5 class="card-title fs-6"><?php echo $p['nombre']; ?></h5>
                            <div>
                                <p class="text-info fw-bold mb-2">$<?php echo number_format($p['precio'], 0, ',', '.'); ?></p>

                                <button class="btn btn-info btn-sm w-100 fw-bold agregar-carrito"
                                        data-id="<?php echo $p['id']; ?>"
                                        data-nombre="<?php echo $p['nombre']; ?>"
                                        data-precio="<?php echo $p['precio']; ?>">
                                    AGREGAR AL CARRITO
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-white py-5">
                <i class="bi bi-search fs-1 text-secondary"></i>
                <h4 class="mt-3">No encontramos nada que coincida con "<?php echo htmlspecialchars($busqueda); ?>"</h4>
                <p class="text-secondary">Prueba con palabras más generales como "Intel", "RTX" o "Monitor".</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>