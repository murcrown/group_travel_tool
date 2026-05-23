/* Al cargar la página, consulta al servidor por una serie de datos,
estos datos  son insertados en el archivo home.html, mostrando los datos
actualizados, hemos seguido una estructora muy similar a la vista en los
ejemplos de las videotutorias*/

document.addEventListener("DOMContentLoaded", function () {
  function getData() {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../controlador/homeController.php", true);

    xhr.onload = function () {
      if (this.status == 200) {
        //Usamos Try / Catch para controlar los posibles errores o excepciones.
        try {
          /* Almacenamos la información procedente de la BBDD en la variable data,
          esta información se encuentra en formato Json, por lo que usamos el metodo
          JSON.parse para convertir la información de formato texto, a un array 
          que podamos utilisar */
          var data = JSON.parse(this.responseText);
          //Llamamos a las funciones que pintaran los datos en el archivo html, data pasado como parametro
          printId(data);
          printItinerary(data);
          printBill(data);
          printDebt(data);
        } catch (error) {
          console.error("Error al procesar el JSON:", error);
        }
      } else {
        console.error("Error en la solicitud:", this.status);
      }
    };
    xhr.send();
  }

  getData();

/* Esta funcion se encargara de crear las columnas y filas de la tabla
 con los datos de Itinerario */
  function printItinerary(data) {
    /* Almacenamos los datos de itinerario en la constante itineraryData,
    tambien creamos la constante table, que hace referencia a la tabla del HTML
    en la que se almacenarán los datos */
    const itineraryData = data.itineraryData;
    const table = document.querySelector("#itineraryTable tbody");
    /* Recorremos el array de datos de itinerario que almacenamos en la constante,
    por cada iteración se crea una fila y una serie de columnas en las que se almacenan
    los datos correspondientes a cada sección de la tabla itinerario */
    for(var i = 0; i < itineraryData.length; i++){
        var info = itineraryData[i];

        var row = document.createElement("tr");
        var columnId = document.createElement("td");
        columnId.textContent = info.id_itinerario
        var columnItinerary = document.createElement("td");
        columnItinerary.textContent = info.destino
        var columnDates = document.createElement("td");
        columnDates.textContent = info.fecha //Revisar ppor que no muestra la fecha
        var columnResult = document.createElement("td");
        columnResult.textContent = info.resultado_votacion
        /* Usamos apendChild para insertar las columnas en la fila creada y tambien,
        la fila en el Tbody de la tabla que se encuentra en el archivo home.HTML */
        row.appendChild(columnId);
        row.appendChild(columnItinerary);
        row.appendChild(columnDates);
        row.appendChild(columnResult);
        table.appendChild(row);
    }

    
}
/* Esta funcion se encargara de crear las columnas y filas de la tabla
 con los datos de gastos */
function printBill(data) {

  const billsData = data.billsData;
  const table = document.querySelector("#billsTable tbody");
  
  for(var i = 0; i < billsData.length; i++){
      var info = billsData[i];

      var row = document.createElement("tr");
      var columnId = document.createElement("td");
      columnId.textContent = info.id_usuario
      var columnDescription = document.createElement("td");
      columnDescription.textContent = info.descripcion
      var columnAmount = document.createElement("td");
      columnAmount.textContent = info.monto
      var columnDate = document.createElement("td");
      columnDate.textContent = info.fecha

      row.appendChild(columnId);
      row.appendChild(columnDescription);
      row.appendChild(columnAmount);
      row.appendChild(columnDate);
      table.appendChild(row);
  }

  
}
/* Esta funcion se encargara de crear las columnas y filas de la tabla
 con los datos de deudas */
function printDebt(data) {

  const debtData = data.debtData;
  const table = document.querySelector("#debtTable tbody");
  
  for(var i = 0; i < debtData.length; i++){
      var info = debtData[i];

      var row = document.createElement("tr");
      var columnId = document.createElement("td");
      columnId.textContent = info.id_usuario
      var columnAmount = document.createElement("td");
      columnAmount.textContent = info.monto
      
      row.appendChild(columnId);
      row.appendChild(columnAmount);
      table.appendChild(row);
  }
}

function printId(data) {

  const idInfo = data.arrayIdData;
  const title = document.getElementById("userIdContainer");
  
  for(var i = 0; i < idInfo.length; i++){
      var info = idInfo[i];

      var h1 = document.createElement("h1");
      h1.textContent = "ID usuario #" + info.id_usuario
      
      title.appendChild(h1);
  }
}
});