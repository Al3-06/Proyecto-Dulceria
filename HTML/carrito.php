<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Carrito</title>
    <style>
        body {
            background: linear-gradient(to right, #005AA7, #FFFDE4);
        }

        .container {
            margin-bottom: 350px;
        }

        .row {
            background-color: white;
            width: 70%;
            position: relative;
            display: inline-block;
        }

        .img {
            width: 150px;
            height: auto;
            margin: 35px 25px;
            display: inline-block;
        }

        .nombre_producto {
            position: absolute;
            width: min-content;
            display: inline-block;
            top: 35px;
        }

        .pecios_productos {
            width: min-content;
            float: right;
            margin-top: 35px;
            margin-right: 20px;
        }

        .cantidad {
            width: min-content;
            float: right;
        }

        .productos .btn-eliminar {
            float: right;
            width: min-content;
            margin-right: 15px;
            margin-bottom: 15px;
            border: none;
            background-color: transparent;
            color: rgb(47, 188, 253);
            transition: .5s;
        }

        .productos .btn-eliminar:hover {
            color: rgb(11, 0, 128);
            text-decoration: underline;
        }


        /*Lista de productos*/
        .container .cantidad-total {
            background-color: rgb(255, 255, 255);
            width: 28%;
            float: right;
            align-items: center;
            top: 25px;
            position: sticky;
            justify-content: center;
        }

        .cantidad-total li {
            list-style: square;
            margin: 5px 0;
            font-size: 1.1em;
        }

        .cantidad-total a {
            text-decoration: none;
            color: black;
        }

        .cantidad-total a:hover {
            color: blue;
        }

        .cantidad-total-sub-caja img {
            width: 18%;
            height: 18%;
            margin: 5px;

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
</head>

<body>
    <!--Barra de navegacion-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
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
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="principal.php">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="productos.php">Catalogo</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="inicio_sesion.php">Inicio Sesion</a></li>
                            <li><a class="dropdown-item" href="conoce_mas.php">Conoce más</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 50px 75px;">
        <h1 class="h2">MI CARRITO</h1>
        <br><br>
        <div class="cantidad-total">
            <h2 class="h5" style="padding: 15px;">Resumen</h2>
            <br><br>
            <div class="conten">
                <div class="total">
                    <span>
                        <p style="float: left; padding: 0 15px;">Total: </p>
                        <p style="float: right; padding: 0 15px;"><b id="total">00</b></p>
                    </span>
                </div>
                <br><br><br>
                <div class="justify-content-center">
                    <button class="btn btn-primary w-100" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Comprar</button>
                </div>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight"
                    aria-labelledby="offcanvasRightLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasRightLabel">Datos Bancarios</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">

                        <form>

                            <div class="col">
                                <label for="titularTarjeta" class="form-label">Titular de la tarjeta</label>
                                <input type="text" class="form-control border-dark" id="titularTarjeta"
                                    style="text-transform: uppercase;" required>
                            </div>
                            <br>
                            <div class="col">
                                <label for="numeroTarjeta" class="form-label">Numero de tarjeta</label>
                                <input type="number" class="form-control border-dark" id="numeroTarjeta" required>
                            </div>

                            <br>

                            <div class="col-md-8">
                                <label for="fecha" class="form-label">Dame la fecha de vencimiento</label>
                                <input type="date" class="form-control  border-dark" id="fecha" required>
                            </div>
                            <br>
                            <div class="col-md-4">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="number" class="form-control  border-dark" id="cvv" required>
                            </div>

                            <br><br><br>

                            <div class="row justify-content-center">

                                <div class="col-md-12">
                                    <button class="btn btn-primary" onclick="verificarRealizarCompra()">Realizar
                                        Compra</button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>

            <br><br><br>
            <p style="background-color: gray; height: 40px; opacity: .1;"></p>
            <div class="cantidad-total-sub-caja" style="margin-top: 25px; text-align: center;">
                <h2 class="h6" style="color: gray; opacity: .9;">Metodos de pago permitidos</h2>
                <img src="../img/tarjetas/mercado-pago.png">
                <img src="../img/tarjetas/OIP.jpeg">
                <img src="../img/tarjetas/R.png">
                <img src="../img/tarjetas/Visa-Logo-High-Quality-PNG.png">
            </div>
        </div>

        <div id="lista-carrito"></div>

    </div>

    </div>
    </div>

    <br><br><br><br><br>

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
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-compat/3.0.0-alpha1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            mostrarCarrito();
        });

        function mostrarCarrito() {
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
            const listaCarrito = document.getElementById('lista-carrito');
            const totalElement = document.getElementById('total');
            let totalCarrito = 0;

            // Agrupar productos por nombre
            const productosAgrupados = agruparProductos(carrito);

            // Limpiar el contenido previo
            listaCarrito.innerHTML = '';

            productosAgrupados.forEach(producto => {
                const productoElement = document.createElement('div');
                productoElement.classList.add('producto');
                productoElement.innerHTML = `
            <form id="compraForm">
            <div class="row justify-content-center" style="margin-bottom: 25px;">
                <div class="productos">
                    <img class="img" src="${producto.imagen}">
                    <h6 class="nombre_producto" style="font-size: 1.3em;" id="nombre">${producto.nombre}</h6>
                    <p class="pecios_productos"><b id="precio">$${producto.precio}.00</b></p>
                    <br>
                    <div class="cantidad" style="margin-right: 15px; margin-bottom: 15px;">
                        <div class="btn-group" role="group">
                            <p style="margin-right: 15px;">Cantidad:</p>
                            <button type="button" class="btn btn-outline-primary" onclick="eliminarDelCarrito('${producto.nombre}')">-</button>
                            <button type="button" class="bordered border-primary" id="cantidad">${producto.cantidad}</button>
                            <button type="button" class="btn btn-outline-primary" onclick="agregarAlCarrito('${producto.nombre}', ${producto.precio})">+</button>
                        </div>
                    </div>
                    <br><br><br>
                    <button class="btn-eliminar" onclick="eliminarProducto('${producto.nombre}')">Eliminar</button>
                </div>
            </div>
            
            
            </form>
        `;
                listaCarrito.appendChild(productoElement);
                totalCarrito += parseFloat(producto.precio) * producto.cantidad;
            });

            toatalcantidad = numeral(totalCarrito);
            totalElement.textContent = toatalcantidad.format('$0,0.00');
        };

        // Función para agrupar productos por nombre
        function agruparProductos(carrito) {
            const productosAgrupados = [];
            carrito.forEach(producto => {
                const existente = productosAgrupados.find(p => p.nombre === producto.nombre);
                if (existente) {
                    existente.cantidad++;
                } else {
                    productosAgrupados.push({ ...producto, cantidad: 1 });
                }
            });
            return productosAgrupados;
        };



        function eliminarProducto(nombre) {
            // Obtener o inicializar el carrito desde el almacenamiento local
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

            // Filtrar el producto con el nombre especificado
            carrito = carrito.filter(producto => producto.nombre !== nombre);

            // Guardar el carrito actualizado en el almacenamiento local
            localStorage.setItem('carrito', JSON.stringify(carrito));
            cargarPagina();
        };

        function cargarPagina() {
            location.reload();
        };

        function agregarAlCarrito(nombre, precio) {
            // Obtener o inicializar el carrito desde el almacenamiento local
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

            // Agregar el producto al carrito
            carrito.push({ nombre, precio });

            // Guardar el carrito en el almacenamiento local
            localStorage.setItem('carrito', JSON.stringify(carrito));
            mostrarCarrito();
        };

        function eliminarDelCarrito(nombre) {
            // Obtener el carrito desde el almacenamiento local
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
            // Encontrar el índice del producto en el carrito por su nombre
            const indice = carrito.findIndex(producto => producto.nombre === nombre);
            // Si el producto está en el carrito, eliminarlo
            if (indice !== -1) {
                // Reducir la cantidad del producto en lugar de eliminarlo
                if (carrito[indice].cantidad > 1) {
                    carrito[indice].cantidad--;
                } else {
                    // Si la cantidad es 1, eliminar completamente el producto del carrito
                    carrito.splice(indice, 1);
                }

                // Guardar el carrito actualizado en el almacenamiento local
                localStorage.setItem('carrito', JSON.stringify(carrito));

                mostrarCarrito();
            }

        };


        function verificarCarrito() {
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

            if (carrito.length === 0) {
                alert('No tienes ningun producto aun en tu carrito, porque no buscas algo que te guste.');
            }
            else {
                RealizarCompra();
            }
        };

        function verificarRealizarCompra() {
            let titular = document.getElementById('titularTarjeta');
            let numeroTarjeta = document.getElementById('numeroTarjeta');
            let fecha = document.getElementById('fecha');
            let cvv = document.getElementById('cvv');

            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];



            if (titular.value && numeroTarjeta.value && fecha.value && cvv.value) {
                verificarCarrito();
            }
            else {
                alert('Porfavor llene los datos de su tarjeta.');
            }
        };


        function RealizarCompra() {
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    let agrupar = agruparProductos(carrito);


    agrupar.forEach(producto => {
        let total_precio = producto.cantidad * producto.precio;

        let nombre_producto = producto.nombre;
        let cantidad_producto = producto.cantidad;
        let id_producto = producto.id;
        let precio_producto = producto.precio;
        let fecha_Pedido = new Date();

        $.post('procesar_compra.php', {
            nombre: nombre_producto,
            cantidad: cantidad_producto,
            id: id_producto,
            precio_producto: precio_producto,
            precio_total: total_precio,
            fecha_Pedido: fecha_Pedido
        })
        .done(function (data) {

                console.log('Todas las solicitudes se han completado con éxito.');

                // Filtrar el producto con el nombre especificado
                carrito = carrito.filter(producto => producto.nombre !== nombre_producto);

                // Limpiar el carrito
                localStorage.setItem('carrito', JSON.stringify([]));

                alert('COMPRA REALIZADA EXITOSAMENTE. !MUCHAS GRACIAS¡ :)');
            
        })
        .fail(function (error) {
            alert('Error: ' + error.responseText);
        });
    });
}


    </script>
</body>

</html>