<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro Kiosko</title>
<style>
  body { font-family: Arial, sans-serif; margin: 15px; background: #eee; }
  .caja { background: white; padding: 15px; margin-bottom: 15px; border-radius: 8px; }
  input { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; font-size: 16px; }
  button { width: 100%; padding: 12px; font-size: 16px; color: white; background: blue; border: none; border-radius: 5px; }
  .rojo { background: red; }
  .verde { background: green; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; font-size: 14px; }
  .boton-chico { width: auto; padding: 5px 10px; font-size: 12px; margin: 0; }
</style>
</head>
<body>

<h2>Registro de Ventas</h2>

<div class="caja">
  <label>Producto:</label>
  <input type="text" id="producto" placeholder="Ej: Alfajor">
  
  <label>Cantidad:</label>
  <input type="number" id="cantidad" value="1">
  
  <button onclick="agregarVenta()">Guardar Venta</button>
</div>

<div class="caja">
  <h3>Lista de Ventas</h3>
  <div id="lista"></div>
  <button class="verde" onclick="exportar()" style="margin-top: 15px;">Exportar a Excel</button>
  <button class="rojo" onclick="borrarTodo()" style="margin-top: 10px;">Borrar Todo</button>
</div>

<script>
// 1. Cargar las ventas guardadas al abrir la página
var ventas = JSON.parse(localStorage.getItem("misVentas")) || [];

// 2. Función para mostrar la lista en pantalla
function mostrarLista() {
  var textoHTML = "<table><tr><th>Producto</th><th>Cant.</th><th>Fecha</th><th></th></tr>";
  
  for (var i = 0; i < ventas.length; i++) {
    textoHTML = textoHTML + "<tr>";
    textoHTML = textoHTML + "<td>" + ventas[i].producto + "</td>";
    textoHTML = textoHTML + "<td>" + ventas[i].cantidad + "</td>";
    textoHTML = textoHTML + "<td>" + ventas[i].fecha + "</td>";
    textoHTML = textoHTML + "<td><button class='rojo boton-chico' onclick='borrarUna(" + i + ")'>X</button></td>";
    textoHTML = textoHTML + "</tr>";
  }
  
  textoHTML = textoHTML + "</table>";
  
  if (ventas.length === 0) {
    document.getElementById("lista").innerHTML = "<p>No hay ventas anotadas.</p>";
  } else {
    document.getElementById("lista").innerHTML = textoHTML;
  }
}

// 3. Función para agregar una venta nueva
function agregarVenta() {
  var prod = document.getElementById("producto").value;
  var cant = document.getElementById("cantidad").value;
  var fechaActual = new Date().toLocaleDateString(); // Solo la fecha corta (ej: 12/5/2024)

  if (prod === "") {
    alert("Por favor, escribí un producto.");
    return;
  }

  // Creamos el objeto de la venta
  var nuevaVenta = { producto: prod, cantidad: cant, fecha: fechaActual };
  
  // Lo agregamos a la lista y lo guardamos
  ventas.push(nuevaVenta);
  localStorage.setItem("misVentas", JSON.stringify(ventas));

  // Limpiamos las cajas para la próxima
  document.getElementById("producto").value = "";
  document.getElementById("cantidad").value = "1";

  // Actualizamos la pantalla
  mostrarLista();
}

// 4. Función para borrar una sola venta si te equivocaste
function borrarUna(posicion) {
  ventas.splice(posicion, 1); // Saca el elemento de la lista
  localStorage.setItem("misVentas", JSON.stringify(ventas));
  mostrarLista();
}

// 5. Función para borrar TODO
function borrarTodo() {
  var seguro = confirm("¿Seguro que querés borrar todo?");
  if (seguro === true) {
    ventas = [];
    localStorage.setItem("misVentas", JSON.stringify(ventas));
    mostrarLista();
  }
}

// 6. Función para exportar a Excel (Genera un archivo CSV)
function exportar() {
  if (ventas.length === 0) {
    alert("No hay ventas para exportar.");
    return;
  }

  var textoCSV = "Fecha,Producto,Cantidad\n"; // Encabezados

  for (var i = 0; i < ventas.length; i++) {
    textoCSV = textoCSV + ventas[i].fecha + "," + ventas[i].producto + "," + ventas[i].cantidad + "\n";
  }

  // Crear el archivo y descargarlo
  var enlace = document.createElement("a");
  enlace.href = "data:text/csv;charset=utf-8," + encodeURIComponent(textoCSV);
  enlace.download = "ventas_kiosko.csv";
  enlace.click();
}

// Iniciar mostrando la lista al abrir
mostrarLista();
</script>

</body>
</html>
