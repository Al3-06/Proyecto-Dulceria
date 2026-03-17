const formulario = document.getElementById('form');
const inputs =  document.querySelectorAll('#form input');

const expresiones = {
	nombre: /^[a-zA-ZÀ-ÿ\s]{1,40}$/, // Letras y espacios, pueden llevar acentos.
	correo: /^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$/,
	telefono: /^\d{7,14}$/ // 7 a 14 numeros.
};

const campos={
	nombre:false,
	correo:false,
	telefono:false
};

const validarForm = (e) =>{
	switch(e.target.name){
		case "usuario":
			validarInputs(expresiones.nombre,e.target,"usuario");
			break;
		
		case "numero":
			validarInputs(expresiones.telefono,e.target,"numero");
			break;

		case "correo_electronico":
			validarInputs(expresiones.correo,e.target,"correo_electronico");
			break;
	}
};

const validarInputs = (expresion,input,campo) =>{
	if(expresion.test(input.value)){
		document.querySelector(`.${campo}`).classList.add("correcto_activo");
		document.querySelector(`.${campo}`).classList.remove("error_activo");
		campos[campo]=true;
	}
	else{
		document.querySelector(`.${campo}`).classList.remove("correcto_activo");
		document.querySelector(`.${campo}`).classList.add("error_activo");
		campos[campo]=false;
	}
	
};
inputs.forEach((input)=>{
	input.addEventListener('keyup', validarForm);
	input.addEventListener('blur', validarForm);
});

formulario.addEventListener('submit',(e)=>{
	e.preventDefault();

	const terminos = document.getElementById('terminos');
	
	if(campos.nombre && campos.correo && campos.telefono && campos.contraseña && terminos.checked){
		formulario.reset();

		document.querySelector('.mensaje_error').classList.remove('mensaje_error_activo');

		location.href="principal.php";
	}
	else{
		document.querySelector('.mensaje_error').classList.add('mensaje_error_activo');

		if(campos.nombre){
		}
		else{
			document.querySelector(`.nombre`).classList.add("error_activo");
		}

		if(campos.telefono){
		}
		else{
			document.querySelector(`.telefono`).classList.add("error_activo");
		}

		if(campos.correo){
		}
		else{
			document.querySelector(`.correo`).classList.add("error_activo");
		}
		if(terminos.checked){
		}
		else{
			document.querySelector('.terminos_y_condiciones').classList.add('terminos_y_condiciones_error');
		}
	}
}
);

