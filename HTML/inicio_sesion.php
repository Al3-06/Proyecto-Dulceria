<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <title>Inicio Sesion</title>
  <style>
    body {
      background: linear-gradient(to right, #005aa7, #fffde4);
    }

    .terminos_y_condiciones {
      margin-top: 20px;
    }

    .btn-outline-primary {
      font-size: 1.5em;
    }

    .terminos_y_condiciones_error {
      color: red;
    }

    .inputs {
      width: 100%;
      background-color: white;
    }

    .correcto_activo {
      border: 3px solid green;
    }

    .error_activo {
      border: 3px solid red;
    }

    .mesaje {
      display: none;
    }

    .mensaje_error {
      font-family: "Noto Serif Balinese", serif;
      display: none;
      color: red;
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
      transition: 0.7s;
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
      transition: 0.7s;
    }

    .terminos_y_condiciones a:hover {
      text-decoration: overline;
      color: black;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand text-primary" href="#"><img src="../img/logo/Screenshot_20230914_092428.png" style="
              height: 45px;
              width: 45px;
              border-radius: 3em;
              margin-right: 10px;
            " />Dulceria Ultramar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item dropdown">
            <a class="nav-link" href="javascript: history.go(-1)" role="button">
              Regresar
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <br /><br /><br /><br /><br />
  <center>
    <h1 class="display-1">INICIO DE SESIÓN</h1>
  </center>

  <br /><br /><br />

  <form id="form" class="border border-dark border-3 rounded" method="post" action="principal.php"
    enctype="multipart/form-data" style="width: 40rem; padding: 30px; margin: auto">
    <div class="container">
      <div class="row justify-content-center">
        <div class="form-group">
          <label for="usuario" class="form-label">Usuario</label>
          <input class="form-control w-100 border-dark" type="text" name="usuario" id="usuario" title="Nombre Completo"
            placeholder="Ingresa un usuario"  required/>
        </div>

        <br /><br /><br /><br />

        <div class="form-group">
          <label for="numero" class="form-label">Teléfono</label>
          <input class="form-control w-100 border-dark" type="number" name="numero" id="numero"
            title="Numero de telefono" placeholder="(+52) 1234567890" required/>
        </div>

        <br /><br /><br /><br />

        <div class="form-group">
          <label for="correo_electronico" class="form-label">Correo</label>
          <input class="form-control w-100 border-dark" type="text" name="correo_electronico" id="correo_electronico"
            title="Correo Electronico" placeholder="ejemplo@gmail.com" required/>
        </div>

        <br /><br /><br /><br />

        <div class="form-group">
          <label for="direccion" class="form-label">Dirección</label>
          <input class="form-control w-100 border-dark" type="text" name="direccion" id="direccion" title="direccion"
            placeholder="Calle Cualquiera 123, Cualquier Lugar" required/>
        </div>

        <br /><br /><br /><br />

        <div class="form-group">
          <label for="contraseña" class="form-label">Contraseña</label>
          <input class="form-control w-100 border-dark" type="password" name="contraseña" id="contraseña"
            title="contraseña" placeholder="*******" required/>
        </div>

        <br /><br /><br /><br />

        <div class="form-group" class="form-label">
          <label for="confirmar_contraseña">Confirmar Contraseña</label>
          <input class="form-control w-100 border-dark" type="password" name="confirmar_contraseña"
            id="confirmar_contraseña" title="Confirmar Contraseña" placeholder="*******" required/>
        </div>

        <br />

        <div class="terminos_y_condiciones">
          <input class="form-check-input border-dark" id="terminos" name="terminos" title="Terminos y condiciones"
            type="checkbox" required/>
          <label for="terminos" class="form-check-label">Terminos y condiciones</label>
        </div>

        <br /><br /><br />
        <p class="mensaje_error">
          <i class="fa-solid fa-triangle-exclamation text mensaje">
            Error al iniciar sesión. Por favor, verifique los campos.</i>
        </p>
        <br /><br />

        <button type="submit" class="btn btn-primary" title="Enviar" name="verificar">
          Enviar
        </button>
      </div>
    </div>
  </form>

  <br /><br /><br /><br /><br /><br />

  <footer class="pie_pag">
    <div class="divisor_pie_pag"></div>
    <div class="info_pie_pag">
      <div class="soporte_pago_pie_pag">
        <h3 class="titulo_pie_pag_targetas">Soportes de pago</h3>
        <img class="logos_targetas" src="../img/tarjetas/mercado-pago.png" alt="img_Mercado_pago" />
        <img class="logos_targetas" src="../img/tarjetas/R.png" alt="img_Master_Car" />
        <br />
        <img class="logos_targetas" src="../img/tarjetas/Visa-Logo-High-Quality-PNG.png" alt="img_Visa" />
        <img class="logos_targetas" src="../img/tarjetas/American-Express-Logo.png" alt="img_American_Express" />
      </div>
      <div class="siguenos_pie_pag">
        <h3 class="titulo_pie_pag_siguenos">Siguenos</h3>
        <a href="https://www.facebook.com/" target="_blank" title="facebook"><ion-icon class="pie_pag_iconos_siguenos"
            name="logo-facebook"></ion-icon></a>
        <a href="https://twitter.com/i/verified-choose" target="_blank" title="twitter"><ion-icon
            class="pie_pag_iconos_siguenos" name="logo-twitter"></ion-icon></a>
        <a href="https://www.youtube.com/" target="_blank" title="youtube"><ion-icon class="pie_pag_iconos_siguenos"
            name="logo-youtube"></ion-icon></a>
        <a href="https://www.instagram.com/" target="_blank" title="instagram">
          <ion-icon class="pie_pag_iconos_siguenos" name="logo-instagram"></ion-icon></a>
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
        <div class="terminos_y_condiciones">
          <a href="terminos_y_condiciones.php">Terminos y condicines</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://kit.fontawesome.com/30c647b6b9.js" crossorigin="anonymous"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
    crossorigin="anonymous"></script>
    
  <script>
    const formulario = document.getElementById("form");
    const inputs = document.querySelectorAll("#form input");

    const expresiones = {
      nombre: /^[a-zA-ZÀ-ÿ\s]{1,40}$/, // Letras y espacios, pueden llevar acentos.
      correo: /^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$/,
      telefono: /^\d{10}$/, // 7 a 14 numeros.
      contraseña: /^.{4,50}$/,
      direccion: /^[A-Za-z0-9\s.#]+$/g,
    };

    const campos = {
      usuario: false,
      correo_electronico: false,
      numero: false,
      contraseña: false,
      direccion: false,
      confirmacion_contraseña: false,
    };

    const validarForm = (e) => {
      switch (e.target.name) {
        case "usuario":
          validarInputs(expresiones.nombre, e.target, "usuario");
          break;

        case "numero":
          validarInputs(expresiones.telefono, e.target, "numero");
          break;

        case "correo_electronico":
          validarInputs(expresiones.correo, e.target, "correo_electronico");
          break;
        case "direccion":
          validarInputs(expresiones.direccion, e.target, "direccion");
          break;
        case "contraseña":
          validarInputs(expresiones.contraseña, e.target, "contraseña");
          break;
        case "confirmar_contraseña":
          validarContraseña();
          break;
      }
    };

    const validarInputs = (expresion, input, campo) => {
      if (expresion.test(input.value)) {
        document.querySelector(`#${campo}`).classList.add("correcto_activo");
        document.querySelector(`#${campo}`).classList.remove("error_activo");
        document.querySelector(`#${campo}`).classList.remove("border-dark");
        campos[campo] = true;
      } else {
        document
          .querySelector(`#${campo}`)
          .classList.remove("correcto_activo");
        document.querySelector(`#${campo}`).classList.add("error_activo");
        document.querySelector(`#${campo}`).classList.remove("border-dark");
        campos[campo] = false;
      }
    };

    inputs.forEach((input) => {
      input.addEventListener("keyup", validarForm);
      input.addEventListener("blur", validarForm);
    });

    const validarContraseña = () => {
      const contraseña1 = document.getElementById("contraseña");
      const constraseña2 = document.getElementById("confirmar_contraseña");

      if (contraseña1.value != constraseña2.value) {
        document
          .querySelector("#confirmar_contraseña")
          .classList.remove("correcto_activo");
        document
          .querySelector("#confirmar_contraseña")
          .classList.add("error_activo");
        document
          .querySelector(`#confirmar_contraseña`)
          .classList.remove("border-dark");
        campos["confirmacion_contraseña"] = false;
      } else {
        document
          .querySelector("#confirmar_contraseña")
          .classList.add("correcto_activo");
        document
          .querySelector("#confirmar_contraseña")
          .classList.remove("error_activo");
        document
          .querySelector(`#confirmar_contraseña`)
          .classList.remove("border-dark");
        campos["confirmacion_contraseña"] = true;
      }
    };

    formulario.addEventListener("verificar", (e) => {
      e.preventDefault();

      const terminos = document.getElementById("terminos");

      if (
        campos.usuario &&
        campos.correo_electronico &&
        campos.numero &&
        campos.contraseña &&
        campos.direccion &&
        campos.confirmacion_contraseña &&
        terminos.checked
      ) {
        formulario.reset();

        document
          .querySelector(".mensaje_error")
          .classList.remove("mensaje_error_activo");
          window.location.href='/principal.php';
      } else {
        document
          .querySelector(".mensaje_error")
          .classList.add("mensaje_error_activo");

        if (campos.usuario) {
          // Lógica cuando el campo usuario es válido
        } else {
          document.querySelector(`#usuario`).classList.add("error_activo");
          document.querySelector(`#usuario`).classList.remove("border-dark");
        }

        if (campos.numero) {
          // Lógica cuando el campo numero es válido
        } else {
          document.querySelector(`#numero`).classList.add("error_activo");
          document.querySelector(`#numero`).classList.remove("border-dark");
        }

        if (campos.correo_electronico) {
          // Lógica cuando el campo correo_electronico es válido
        } else {
          document
            .querySelector(`#correo_electronico`)
            .classList.add("error_activo");
          document
            .querySelector(`#correo_electronico`)
            .classList.remove("border-dark");
        }

        if (campos.contraseña) {
          // Lógica cuando el campo contraseña es válido
        } else {
          document.querySelector("#contraseña").classList.add("error_activo");
          document.querySelector("#contraseña").classList.remove("border-dark");
        }

        if (campos.direccion) {
          // Lógica cuando el campo direccion es válido
        } else {
          document.querySelector("#direccion").classList.add("error_activo");
          document.querySelector("#direccion").classList.remove("border-dark");
        }

        if (campos.confirmacion_contraseña) {
          // Lógica cuando el campo confirmacion_contraseña es válido
        } else {
          document
            .querySelector("#confirmar_contraseña")
            .classList.add("error_activo");
          document
            .querySelector("#confirmar_contraseña")
            .classList.remove("border-dark");
        }

        if (terminos.checked) {
          // Lógica cuando los términos y condiciones están aceptados
        } else {
          document
            .querySelector(".terminos_y_condiciones")
            .classList.add("terminos_y_condiciones_error");
          document
            .querySelector(".terminos_y_condiciones")
            .classList.remove("border-dark");
        }

      }
    });
  </script>
  
</body>

</html>