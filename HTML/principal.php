<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/img/logo/Screenshot_20230914_092428.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Dulceria Ultramar</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@1,100&display=swap');

        @import url('https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@1,300&display=swap');

        @import url('https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@600&display=swap');

        * {
            box-sizing: border-box;
            padding: 0;
            margin: 0;
        }

        body {
            padding: 0 10px;
            background: linear-gradient(to right, #005AA7, #FFFDE4);
        }

        .img-carrito {
            width: 30px;
            height: 30px;
            transition: .5s;
        }

        .img-carrito.carrito-seleccion {
            width: 55px;
            height: 55px;
            color: crimson;
            transition: .5s;
        }

        /*Carrusel*/

        .carousel-inner img {
            height: 500px;
        }

        .titulo-carrusel {
            color: white;
            background-color: rgba(138, 138, 138, 0.608);
            width: 30%;
            border-radius: .5em;
            margin: auto;
            font-size: 3em;
        }


        /*Lo más vendido*/
        .lo_mas_vendido_titulo {
            margin-top: 5em;
            text-align: center;
            font-size: 4em;
            font-family: 'Josefin Sans', sans-serif;
        }

        .lo_mas_vendido {
            display: flex;
            flex-wrap: wrap;
        }

        .lo_mas_vendido ul {
            display: flex;
            margin: 0;
            padding: 0;
        }

        .lo_mas_vendido li {
            flex-grow: 1f 1f 1f 1f;
            font-family: 'Roboto Slab', serif;
            width: 23%;
            list-style: none;
            margin: 25px auto 25px
        }

        .lo_mas_vendido img {
            width: 100%;
            height: 50%;
        }

        @media(max-width:750px) {
            .lo_mas_vendido_titulo {
                font-size: 2.5em;
            }

            .lo_mas_vendido li svg .bi-star-fill {
                width: 1;
                height: 1;
            }

            .lo_mas_vendido h3 {
                font-size: 1.1em;
            }

            .lo_mas_vendido p {
                font-size: .8em;
            }
        }

        /*Top 1 de cada pais*/
        .top_cada_pais_titulo {
            text-align: center;
            margin-top: 250px;
            margin-bottom: 50px;
            font-size: 4em;
            font-family: 'Josefin Sans', sans-serif;
        }

        .top_cada_pais {
            display: grid;
        }

        .top_cada_pais ul {
            display: grid;
            grid-template-columns: 45% 45%;
            gap: 35px;
            justify-content: center;
            align-content: center;
            padding: 0;
            margin: auto;
        }

        .top_cada_pais li {
            text-align: center;
            list-style: none;
            padding: 10px;
            margin: 25px auto 25px;
            font-family: 'Roboto Slab', serif;
            background-color: rgb(221, 246, 255);
            border-radius: 1em;
            transition: .5s;
            cursor: pointer;
        }

        .top_cada_pais li:hover {
            background-color: rgb(188, 188, 188);
        }

        .top_cada_pais img {
            height: 50%;
            width: 80%;
        }

        .top_cada_pais p {
            margin: 30px auto;
            font-size: 1.3em;
        }

        @media(max-width:900px) {
            .top_cada_pais ul {
                grid-template-columns: 100%;
            }

            .top_cada_pais li {
                margin-bottom: 50px;
            }
        }

        .eslogan {
            background-color: black;
            color: white;
            text-align: center;
            font-size: 3em;
            font-family: cursive;
            opacity: .5;
            margin-top: 150px;
        }

        /*Pie de pagina*/
        .pie_pag {
            bottom: 0;
            position: static;
            margin-top: 100px;
            height: 230px;
            width: 100%;
        }

        .info_pie_pag {
            text-align: center;
            height: 100%;
            width: 100%;

        }

        .soporte_pago_pie_pag {
            float: left;
            padding-left: 100px;
        }

        .titulo_pie_pag_targetas {
            color: black;
            font-size: 1.5;
        }

        .logos_targetas {
            height: 40px;
            margin: 5px;
        }

        .titulo_pie_pag_siguenos {
            color: black;
            font-size: 1.5;
        }

        .siguenos_pie_pag {
            float: left;
            padding-left: 200px;
        }

        .pie_pag_iconos_siguenos {
            font-size: 2em;
            border-radius: 5em;
            color: rgb(146, 146, 146);
            margin-right: 15px;
            cursor: pointer;
            transition: .7s;
        }

        .pie_pag_iconos_siguenos:hover {
            color: black;
        }

        .contactos {
            float: right;
            margin-right: 120px;
            font-size: 15px;
        }

        .divisor_pie_pag {
            background-color: gray;
            height: 2px;
            width: 100%;
        }

        .titulo_pie_pag_2 {
            color: black;
            font-size: 1.5;
            margin: 15px 0 25px 25px;
        }

        .info_pie_pag_2 {
            height: 100px;
            width: 100%;
        }

        .paises_produccion {
            float: left;
            font-size: 15px;
            width: 100%;
        }

        .lista_paises_produccion {
            float: left;
            text-decoration: underline;
            margin-left: 30px;
        }

        .terminos_y_condiciones a {
            float: right;
            font-size: 25px;
            text-decoration: none;
            margin-right: 25px;
            color: rgb(146, 146, 146);
            transition: .7s;
        }

        .terminos_y_condiciones a:hover {
            text-decoration: overline;
            color: black;
        }
    </style>
</head>

<?php
require "../PHP/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $usuario = $_POST['usuario'];
    $numero = $_POST['numero'];
    $correo_electronico = $_POST['correo_electronico'];
    $direccion = $_POST['direccion'];
    $contraseña = $_POST['contraseña'];

    $contraseña_codificada = password_hash($contraseña, PASSWORD_DEFAULT);

    $sql = "INSERT INTO Usuario (nombre_completo, numero, correo_electronico, direccion, Contraseña) 
            VALUES ('$usuario', '$numero', '$correo_electronico', '$direccion', '$contraseña_codificada')";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert('Iniciaste Sesión');</script>";
    } else {
        echo "Error en la consulta: " . $conexion->error;
    }
}

$conexion->close();
?>


<body>
    <!--Barra de navegacion-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="position: sticky; top: 0; z-index: 5;">
        <div class="container-fluid">
            <a class="navbar-brand text-primary" href="#"><img src="../img/logo/Screenshot_20230914_092428.png"
                    style="height: 45px; width: 45px; border-radius: 3em; margin-right: 10px;">Dulceria Ultramar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Más
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="productos.php">Productos</a></li>
                            <li><a class="dropdown-item" href="#lo_mas_vendido">Lo más vendido</a></li>
                            <li><a class="dropdown-item" href="#topCadaPais">Top 1 de cada pais</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="inicio_sesion.php">Inicio Sesion</a></li>
                            <li><a class="dropdown-item" href="conoce_mas.php">Conoce más</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <a href="carrito.php" style="margin-right: 25px;" title="carrito" class="position-relative"><svg
                            xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-cart4 img-carrito"
                            id="img-carrito" viewBox="0 0 16 16">
                            <path
                                d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3 0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5 2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z" />
                        </svg></a>
                </form>
            </div>
        </div>
    </nav>
    <?php require "../PHP/conexion.php";
    $reintegracion = "UPDATE productos
    SET activo = CASE WHEN cantidad_productos > 0 THEN 1 ELSE activo END";

    $conexion->query($reintegracion);
    
    ?>

    <!--Carrusel-->
    <br><br>
    <div id="carouselExampleInterval" class="carousel slide ms" data-bs-ride="carousel" style="margin: auto;">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="10000">
                <img src="../img/productos/3/principal.png" class="d-block w-70% img-fluid" alt="img-mazapan"
                    title="Mazapan" style="margin: auto;">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="titulo-carrusel">MUEGANOS</h1>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="../img/productos/10/principal.png" class="d-block w-70% img-fluid" alt="img_brigadeiro"
                    title="Brigadeiro" style="margin: auto;">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="titulo-carrusel">
                        PASTILA</h1>
                </div>
            </div>
            <div class="carousel-item">
                <img src="../img/productos/24/principal.png" class="d-block w-70% img-fluid" alt="img_hershey"
                    title="Hershey" style="margin: auto;">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="titulo-carrusel">CHEESE CAKE</h1>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev carousel-dark" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next carousel-dark" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <div id="lo_mas_vendido"></div>

    <!--lo mas vendido-->
    <h2 class="lo_mas_vendido_titulo">LO MÁS VENDIDO</h2>
    <div class="divisor_pie_pag"></div>

    <br><br><br><br><br>

    <div class="container">
        <div class="row row-cols-md2">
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
                    $precio_formato = '$' . number_format($precio, 2, '.', '');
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
                                    <button type="submit" class="btn btn-outline-dark"
                                        onclick="agregarAlCarrito('<?php echo $filas['nombre_producto']; ?>', '<?php echo $precio; ?>','<?php echo $imagen; ?>', '<?php echo $filas['id_producto']; ?>')">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>

        </div>
    </div>

    <br><br><br>

    <div id="topCadaPais"></div>
    <!--Top 1 de cada pais-->

    <h2 class="top_cada_pais_titulo">TOP 1 DE CADA PAIS</h2>
    <div class="divisor_pie_pag"></div>
    <br><br><br><br><br>
    <div class="container">
        <div class="row row-cols-md-2 justify-content-center">
            <?php
            require "../PHP/conexion.php";

            $sql = "(SELECT *
            FROM productos
            WHERE pais_origen = 'MEXICO'
            ORDER BY cantidad_productos ASC
            LIMIT 1)
            
            UNION ALL
            
            (SELECT *
            FROM productos
            WHERE pais_origen = 'CHINA'
            ORDER BY cantidad_productos ASC
            LIMIT 1);";

            if ($recibir = $conexion->query($sql)) {
                while ($filas = $recibir->fetch_assoc()) {
                    $id = $filas['id_producto'];
                    $nombre = $filas['nombre_producto'];
                    $precio = $filas['precio_producto'];
                    $precio_formato = '$' . number_format($precio, 2, '.', '');
                    $imagen = "../img/productos/" . $id . "/principal.png";

                    ?>
                    <div class="col text-center" style="width: 30rem;">
                        <div class="card shadow-sm">
                            <img src="<?php echo $imagen; ?>" class="card-img-top" style="height: 12em;">
                            <br><br>
                            <div class="card-body">
                                <div class="card-title">
                                    <h2>
                                        <?php echo $nombre; ?>
                                    </h2>
                                </div>
                                <div class="card-text">
                                    <h4>
                                        <?php echo $precio_formato; ?>
                                    </h4>
                                </div>
                                <br><br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-outline-dark"
                                        onclick="agregarAlCarrito('<?php echo $filas['nombre_producto']; ?>', '<?php echo $precio; ?>','<?php echo $imagen; ?>', '<?php echo $filas['id_producto']; ?>')">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>
        </div>

        <br><br>

        <div class="row row-cols-md-2 justify-content-center">
            <?php
            require "../PHP/conexion.php";

            $sql = "
            (SELECT *
            FROM productos
            WHERE pais_origen = 'RUSIA'
            ORDER BY cantidad_productos ASC
            LIMIT 1)
            
            UNION ALL
            
            (SELECT *
            FROM productos
            WHERE pais_origen = 'ESPAÑA'
            ORDER BY cantidad_productos ASC
            LIMIT 1);";

            if ($recibir = $conexion->query($sql)) {
                while ($filas = $recibir->fetch_assoc()) {
                    $id = $filas['id_producto'];
                    $nombre = $filas['nombre_producto'];
                    $precio = $filas['precio_producto'];
                    $precio_formato = '$' . number_format($precio, 2, '.', '');
                    $imagen = "../img/productos/" . $id . "/principal.png";

                    ?>
                    <div class="col text-center" style="width: 30rem;">
                        <div class="card shadow-sm">
                            <img src="<?php echo $imagen; ?>" class="card-img-top" style="height: 12em;">
                            <br><br>
                            <div class="card-body">
                                <div class="card-title">
                                    <h2>
                                        <?php echo $nombre; ?>
                                    </h2>
                                </div>
                                <div class="card-text">
                                    <h4>
                                        <?php echo $precio_formato; ?>
                                    </h4>
                                </div>
                                <br><br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-outline-dark"
                                        onclick="agregarAlCarrito('<?php echo $filas['nombre_producto']; ?>', '<?php echo $precio; ?>','<?php echo $imagen; ?>', '<?php echo $filas['id_producto']; ?>')">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>
        </div>

        <br><br>

        <div class="row row-cols-md-2 justify-content-center">
            <?php
            require "../PHP/conexion.php";

            $sql = "
            (SELECT *
            FROM productos
            WHERE pais_origen = 'VENEZUELA'
            ORDER BY cantidad_productos ASC
            LIMIT 1)
            
            UNION ALL
            
            (SELECT *
            FROM productos
            WHERE pais_origen = 'JAPON'
            ORDER BY cantidad_productos ASC
            LIMIT 1);";

            if ($recibir = $conexion->query($sql)) {
                while ($filas = $recibir->fetch_assoc()) {
                    $id = $filas['id_producto'];
                    $nombre = $filas['nombre_producto'];
                    $precio = $filas['precio_producto'];
                    $precio_formato = '$' . number_format($precio, 2, '.', '');
                    $imagen = "../img/productos/" . $id . "/principal.png";

                    ?>
                    <div class="col text-center" style="width: 30rem;">
                        <div class="card shadow-sm">
                            <img src="<?php echo $imagen; ?>" class="card-img-top" style="height: 12em;">
                            <br><br>
                            <div class="card-body">
                                <div class="card-title">
                                    <h2>
                                        <?php echo $nombre; ?>
                                    </h2>
                                </div>
                                <div class="card-text">
                                    <h4>
                                        <?php echo $precio_formato; ?>
                                    </h4>
                                </div>
                                <br><br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-outline-dark"
                                        onclick="agregarAlCarrito('<?php echo $filas['nombre_producto']; ?>', '<?php echo $precio; ?>','<?php echo $imagen; ?>', '<?php echo $filas['id_producto']; ?>')">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>
        </div>
        <br><br>

        <div class="row row-cols-md-2 justify-content-center">
            <?php
            require "../PHP/conexion.php";

            $sql = "
            (SELECT *
            FROM productos
            WHERE pais_origen = 'ESTADOS UNIDOS'
            ORDER BY cantidad_productos ASC
            LIMIT 1);";

            if ($recibir = $conexion->query($sql)) {
                while ($filas = $recibir->fetch_assoc()) {
                    $id = $filas['id_producto'];
                    $nombre = $filas['nombre_producto'];
                    $precio = $filas['precio_producto'];
                    $precio_formato = '$' . number_format($precio, 2, '.', '');
                    $imagen = "../img/productos/" . $id . "/principal.png";

                    ?>
                    <div class="col text-center" style="width: 30rem;">
                        <div class="card shadow-sm">
                            <img src="<?php echo $imagen; ?>" class="card-img-top" style="height: 12em;">
                            <br><br>
                            <div class="card-body">
                                <div class="card-title">
                                    <h2>
                                        <?php echo $nombre; ?>
                                    </h2>
                                </div>
                                <div class="card-text">
                                    <h4>
                                        <?php echo $precio_formato; ?>
                                    </h4>
                                </div>
                                <br><br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <button type="submit" class="btn btn-outline-dark"
                                        onclick="agregarAlCarrito('<?php echo $filas['nombre_producto']; ?>', '<?php echo $precio; ?>','<?php echo $imagen; ?>', '<?php echo $filas['id_producto']; ?>')">Agregar
                                        al carrito</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php }
            } ?>

        </div>
    </div>

    <div class="eslogan">LOS SABORES NOS CONECTAN</div>


    <footer class="pie_pag">
        <div class="divisor_pie_pag"></div>
        <div class="info_pie_pag">
            <div class="soporte_pago_pie_pag">
                <h3 class="titulo_pie_pag_targetas">Soportes de pago</h3>
                <img class="logos_targetas" src="../img/tarjetas/mercado-pago.png" alt="img_Mercado_pago">
                <img class="logos_targetas" src="../img/tarjetas/R.png" alt="img_Master_Car">
                <br>
                <img class="logos_targetas" src="../img/tarjetas/Visa-Logo-High-Quality-PNG.png" alt="img_Visa">
                <img class="logos_targetas" src="../img/tarjetas/American-Express-Logo.png" alt="img_American_Express">
            </div>
            <div class="siguenos_pie_pag">
                <h3 class="titulo_pie_pag_siguenos">Siguenos</h3>
                <a href="https://www.facebook.com/" target="_blank" title="facebook"><ion-icon
                        class="pie_pag_iconos_siguenos" name="logo-facebook"></ion-icon></a>
                <a href="https://twitter.com/i/verified-choose" target="_blank" title="twitter"><ion-icon
                        class="pie_pag_iconos_siguenos" name="logo-twitter"></ion-icon></a>
                <a href="https://www.youtube.com/" target="_blank" title="youtube"><ion-icon
                        class="pie_pag_iconos_siguenos" name="logo-youtube"></ion-icon></a>
                <a href="https://www.instagram.com/" target="_blank" title="instagram"> <ion-icon
                        class="pie_pag_iconos_siguenos" name="logo-instagram"></ion-icon></a>
            </div>
            <div class="contactos">
                <h3>CONTACTO</h3>
                <div><i>(55) 1234-5678</i></div>
                <div><i>55*******</i></div>
                <div><i>www.sitioincreible.com</i></div>
            </div>

        </div>
        <div class="divisor_pie_pag"></div>
        <div class="info_pie_pag_2">
            <div class="paises_produccion">
                <h3 class="titulo_pie_pag_2">PAÍSES DE PRODUCCIÓN</h3>
                <div class="lista_paises_produccion">México</div>
                <div class="lista_paises_produccion">China</div>
                <div class="lista_paises_produccion">Rusia</div>
                <div class="lista_paises_produccion">España</div>
                <div class="lista_paises_produccion">Venezuela</div>
                <div class="lista_paises_produccion">Japón</div>
                <div class="lista_paises_produccion">Estados Unidos</div>
                <div class="terminos_y_condiciones"><a href="terminos_y_condiciones.php">Terminos y condicines</a>
                </div>
            </div>
        </div>
    </footer>



    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

    <script>
        var cantidad_producto = 0;
        function agregarAlCarrito(nombre, precio, imagen, id) {
            // Obtener o inicializar el carrito desde el almacenamiento local
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

            // Agregar el producto al carrito
            carrito.push({ nombre, precio, imagen, id });

            // Guardar el carrito en el almacenamiento local
            localStorage.setItem('carrito', JSON.stringify(carrito));
            const icon = document.getElementById('img-carrito');
            icon.classList.toggle('carrito-seleccion');

            // Utiliza una función de flecha para setTimeout
            setTimeout(() => {
                icon.classList.remove('carrito-seleccion');
            }, 500);

        }
    </script>
    
</body>

</html>