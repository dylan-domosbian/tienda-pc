<?php 
include 'includes/db.php'; 
include 'includes/header.php'; 
?>

<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-info bg-dark text-white shadow">
                <div class="card-header border-info bg-black text-center">
                    <h3 class="text-info">Cargar Nuevo Componente</h3>
                </div>
                <div class="card-body">
                    <form action="guardar_producto.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Producto</label>
                            <input type="text" name="nombre" class="form-control bg-black text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="categoria" class="form-select bg-black text-white border-secondary" required>
                                <option value="" selected disabled>Seleccioná una categoría...</option>
                                <option value="cooling">Cooling</option>
                                <option value="cpu">Procesadores (CPU)</option>
                                <option value="fuente">Fuentes de Poder</option>
                                <option value="gabinete">Gabinetes</option>
                                <option value="gpu">Placas de Video (GPU)</option>
                                <option value="monitores">Monitores</option>
                                <option value="mother">Motherboards</option>
                                <option value="perifericos">Periféricos</option>
                                <option value="ram">Memorias RAM</option>
                                <option value="ssd">Almacenamiento SSD</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" name="precio" class="form-control bg-black text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control bg-black text-white border-secondary" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-info w-100 fw-bold mt-3">SUBIR A LA TIENDA</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>