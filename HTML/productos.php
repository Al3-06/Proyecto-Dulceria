<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Productos</title>
    <style>
        * {
            margin: 0;
        }

        body {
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

        .cosa {
            background-color: black;
            width: 100%;
            height: 350px;
        }

        .titulo {
            font-family: 'Noto Serif Balinese', serif;
            font-size: 10em;
            padding: 0;
            color: transparent;
            background: linear-gradient(to right, #005AA7, #FFFDE4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            -webkit-text-fill-color: transparent;
        }

        /*Pie de pagina*/
        .pie_pag {
            bottom: 0;
            position: static;
            margin-top: 50px;
            height: 230px;
            width: 100%;
        }

        .info_pie_pag {
            text-align: center;
            height: 100%;
            width: 100%;
            background-color: transparent;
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Balinese&display=swap" rel="stylesheet">
</head>

<body>
    <!--Barra de navegacion-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="position: sticky; top: 0; z-index: 5;">
        <div class="container-fluid">
            <a class="navbar-brand text-primary"><img src="../img/logo/Screenshot_20230914_092428.png"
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
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="principal.php">Inicio</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="inicio_sesion.php">Inicio Sesion</a></li>
                            <li><a class="dropdown-item" href="conoce_mas.php">Conoce más</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="carrito.php" style="margin-right: 25px;" title="carrito" class="position-relative"><svg
                            xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-cart4 img-carrito"
                            id="img-carrito" viewBox="0 0 16 16">
                            <path
                                d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3 0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5 2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z" />
                        </svg></a>
                </div>
            </div>
        </div>
    </nav>


    <div class="cosa" style="padding: 85px;">
        <div class="row justify-content-center">
            <h1 class="text-center text-dark titulo">PRODUCTOS
            </h1>
        </div>
    </div>

    <br><br><br><br>
    <!--Productos-->
    <div class="container">
        <br><br><br>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
            <?php
            require "../PHP/conexion.php";

            $reintegracion = "UPDATE productos
            SET activo = CASE WHEN cantidad_productos > 0 THEN 1 ELSE activo END";

            $conexion->query($reintegracion);

            $sql = $conexion->query("SELECT id_producto, nombre_producto, precio_producto FROM productos WHERE activo = 1");

            foreach ($sql as $row) {
                $id = $row["id_producto"];
                $imagenes = "../img/productos/" . $id . "/principal.png";
                ?>
                <div class="col text-center">
                    <div class="card shadow-sm">
                        <img src="<?php echo $imagenes; ?>" class="card-img-top" style="height: 12em;">
                        <br><br>
                        <div class="card-body">
                            <div class="card-title">
                                <?php echo $row["nombre_producto"]; ?>
                            </div>
                            <div class="card-text">
                                <?php echo '$' . $row["precio_producto"] . '.00'; ?>
                            </div>
                            <br><br>
                            <div class="d-flex justify-content-center align-items-center">
                                <button type="submit" class="btn btn-outline-dark"
                                    onclick="agregarAlCarrito('<?php echo $row['nombre_producto']; ?>', '<?php echo $row['precio_producto']; ?>','<?php echo $imagenes; ?>', '<?php echo $row['id_producto']; ?>')">Agregar
                                    al carrito</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <br><br><br><br>

        <footer class="pie_pag">
            <div class="divisor_pie_pag"></div>
            <div class="info_pie_pag">
                <div class="soporte_pago_pie_pag">
                    <h3 class="titulo_pie_pag_targetas">Soportes de pago</h3>
                    <img class="logos_targetas" src="../img/tarjetas/mercado-pago.png" alt="img_Mercado_pago">
                    <img class="logos_targetas" src="../img/tarjetas/R.png" alt="img_Master_Car">
                    <br>
                    <img class="logos_targetas" src="../img/tarjetas/Visa-Logo-High-Quality-PNG.png" alt="img_Visa">
                    <img class="logos_targetas" src="../img/tarjetas/American-Express-Logo.png"
                        alt="img_American_Express">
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
                    <div><i>55***</i></div>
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
                    <div class="terminos_y_condiciones"><a href="terminos_y_condiciones.php">Terminos y
                            condicines</a></div>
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

                setTimeout(() => {
                    icon.classList.remove('carrito-seleccion');
                }, 500);
            }
        </script>

</body>

</html>