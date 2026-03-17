<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>

    <div class="container">
        <div class="row row-cols-md4">
            <?php
            require "../PHP/conexion.php";

            $sql = "SELECT *
    FROM productos
    WHERE activo=1
    ORDER BY cantidad_productos ASC
    LIMIT 4;";

            if ($recibir = $conexion->query($sql)) {
                while ($filas = $recibir->fetch_assoc()) {
                    $id = $filas['id_producto'];
                    $nombre = $filas['nombre_producto'];
                    $precio = $filas['precio_producto'];
                    $precio_formato = number_format($precio, 2, '.', '');
                    $imagen = "../img/productos/" . $id . "/principal.png";

                    ?>
                    <div class="col text-center">
                        <div class="card shadow-sm">
                            <img src="<?php echo $imagen; ?>" class="card-img-top" style="height: 12em;">
                            <br><br>
                            <div class="card-body">
                                <div class="card-title">
                                    <?php echo $nombre; ?>
                                </div>
                                <div class="card-text">
                                    <?php echo $precio_formato; ?>
                                </div>
                                <br><br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-outline-dark">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>

        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>