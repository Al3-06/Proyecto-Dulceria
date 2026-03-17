<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Acerca de Delicias de ultramar</title>
    <style>
        *{
    margin: 0;
}
body{
    background: linear-gradient(to right, #005AA7, #FFFDE4);
}
.cabecero{
    background-color: rgba(120, 196, 255, 0.791);
    height: 65px;
    width: 85%;
    border-radius: 0 0 10em 0;
}
.regresar{
    background-color: aliceblue;
    border-radius: 1em;
    font-size: 1.3em;
    text-decoration: none;
    float: left;
    margin: 10px 20px 10px 20px;
    padding: 10px;
    color: black;
    transition: .5s;
}
.regresar:hover{
    background-color: lightblue;
}


.contenedor{
    text-align: center;
    margin: 120px auto 300px;
    background-color: lightblue;
    width: 55%;
    border-radius: 2em;
}
.contenedor_logo{
    background-color: lightblue;
    height: 29%;
    width: 100%;
    border-radius: 2em 2em 0 0;
}
.logo{
    float: left;
    border-radius: 15em;
    height: 250px;
    margin: 40px 35px 0px 40px;
}
.titulo{
    width: 50%;
    height: 165px;
    float: right;
    margin-top: 60px;
    text-align: left;
    font-size: 3.5em;
    margin-right: 35px;
    line-height: 75px;
}
span{
    font-size: 20px;
}
.contenedor_informacion{
    background-color: white;
    text-align: left;
    margin-top: 300px !important;
    padding-top: 45px;
    width: 90%;
    padding-bottom: 52px;
    border-radius: 0 0 2em 0;
    padding-left: 25px;
}
.divisor{
    background-color: rgb(00, 127, 227);
    width: 15%;
    height: 6px;
    border-radius: 2em;
}
h3{
    margin-top: 25px;
}

/*Pie de pagina*/
.pie_pag{
    bottom: 0;
    position: static;
    margin-top: 50px;
    height: 230px;
    width: 100%;
}
.info_pie_pag{
    text-align: center;
    height: 100%;
    width: 100%;
    background-color: transparent;
}
.soporte_pago_pie_pag{
    float: left;
    padding-left: 100px;
}
.titulo_pie_pag_targetas{
    color: black;
    font-size: 1.5;
}
.logos_targetas{
    height: 40px;
    margin: 5px;
}
.titulo_pie_pag_siguenos{
    color: black;
    font-size: 1.5;
}
.siguenos_pie_pag{
    float: left;
    padding-left: 200px;
}
.pie_pag_iconos_siguenos{
    font-size: 2em;
    border-radius: 5em;
    color: rgb(146, 146, 146);
    margin-right: 15px;
    cursor: pointer;
    transition: .7s;
}
.pie_pag_iconos_siguenos:hover{
    color: black;
}
.contactos{
    float: right;
    margin-right: 120px;
    font-size: 15px;
}
.divisor_pie_pag{
    background-color: gray;
    height: 2px;
    width: 100%;
}
.titulo_pie_pag_2{
    color: black;
    font-size: 1.5;
    margin: 15px 0 25px 25px;
}
.info_pie_pag_2{
    height: 100px;
    width: 100%;
}
.paises_produccion{
    float: left;
    font-size: 15px;
    width: 100%;
}
.lista_paises_produccion{
    float: left;
    text-decoration: underline;
    margin-left: 30px;
}
.terminos_y_condiciones a{
    float: right;
    font-size: 25px;
    text-decoration: none;
    margin-right: 25px;
    color: rgb(146, 146, 146);
    transition: .7s;
}
.terminos_y_condiciones a:hover{
    text-decoration: overline;
    color: black;
}
    </style>
</head>
<body style="background-color: #efefef;">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
          <a class="navbar-brand text-primary" href="#"><img src="../img/logo/Screenshot_20230914_092428.png" style="height: 45px; width: 45px; border-radius: 3em; margin-right: 10px;">Dulceria Ultramar</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Más
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="nav-link active" aria-current="page" href="principal.php">Inicio</a>
                      </li>
                  <li><a class="nav-link active" href="productos.php">Productos</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="inicio_sesion.php">Inicio Sesion</a></li>
                  <li><a class="dropdown-item" href="conoce_mas.php">Conoce más</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>

    <div class="contenedor">
        <div class="contenedor_logo">
            <img src="../img/logo/Screenshot_20230914_092428.png" alt="img_Logo" class="logo">
            <div class="titulo">DELICIAS <br> ULTRAMAR <br> <span>J G D A</span></div>
        </div>
        <br>
        <div class="contenedor_informacion">
            <div class="contenedor_porposito">
                <h3 class="titulo_porposito">NUESTRO PROPOSITO</h3>
                <div class="divisor"></div>
                <div class="info_proposito">
                    El objetivo principal de nuestroBANCOS O SITIOS DONDE PAGAR sitio web es divulgar la amplia variedad de dulces que se encuentran en todo el mundo. 
                    así como proporcionar información sobre suhistoria y origen, además de brindar detalles sobre la región de donde provienen.
                </div>
            </div>
            <div class="contenedor_proyeccion">
                <h3 class="titulo_proyeccion">PROYECCIÓN</h3>
                <div class="divisor"></div>
                <div class="info_proyeccion">
                    La proyección de nuestra tienda de dulces en línea es buscar celebrar la diversidad cullinaria global al ofrecer una selección única de dulces 
                    y golosinas de diferentes países y culturas.
                </div>
            </div>
            <div class="contenedor_horarios">
                <h3 class="titulo_horarios">HORARIOS</h3>
                <div class="divisor"></div>
                <div class="info_horarios">
                    Puedes hacer tus pedidos apartir de las 10:00am a 11:00pm, hacemos pedidos a toda latinoamerica.
                </div>
            </div>
            <div class="contenedor_bancos">
                <h3 class="titulo_bancos">BANCOS O SITIOS DONDE PAGAR</h3>
                <div class="divisor"></div>
                <div class="info_bancos">
                    <ul>
                        <li>BBVA</li>
                        <li>Citibanamex</li>
                        <li>Santander México</li>
                        <li>Banorte</li>
                        <li>TRANSFERENCIAS:
                            <ul>
                                <li>Oxxo</li>
                                <li>7/24</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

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
                <a href="https://www.facebook.com/" target="_blank" title="facebook"><ion-icon class="pie_pag_iconos_siguenos" name="logo-facebook"></ion-icon></a>
                <a href="https://twitter.com/i/verified-choose" target="_blank" title="twitter"><ion-icon class="pie_pag_iconos_siguenos" name="logo-twitter"></ion-icon></a>
                <a href="https://www.youtube.com/" target="_blank" title="youtube"><ion-icon class="pie_pag_iconos_siguenos" name="logo-youtube"></ion-icon></a>
                <a href="https://www.instagram.com/" target="_blank" title="instagram"> <ion-icon class="pie_pag_iconos_siguenos" name="logo-instagram"></ion-icon></a>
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
                        <div class="terminos_y_condiciones"><a href="/HTML/terminos_y_condiciones.php">Terminos y condicines</a></div>
                </div>
            </div>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>