var cantidad_producto = 0;
function agregar (){
    cantidad_producto = cantidad_producto + 1;
    var productos = document.getElementById('productos');
    productos.innerHTML = cantidad_producto;
}

var cantidad = 1;
function cantidad_resta (){
    if(cantidad > 1){
        cantidad = cantidad -1;
    }
    var indicador = document.getElementById('cantidad')
    indicador.innerHTML = cantidad;
}
function cantidad_suma (){
    if(cantidad >= 0){
        cantidad = cantidad + 1;
    }
    var indicador = document.getElementById('cantidad')
    indicador.innerHTML = cantidad;
}
