//Función para añadir nuevos campos de miembros al formulario de forma dinamica.
function addMembers(){
    const membersController = document.getElementById("membersController");
    const membersSection = document.createElement("input");
    //Definimos las caracteristicas que va a tener nuestro input
    membersSection.type ="text";
    //Esto nos va a permitir agrupar todos los valores con el mismo name en una array.
    membersSection.name ="membersId[]"; 
    membersSection.placeholder ="ID del nuevo miembro"
    membersSection.required
    //Usamos appendChild para añadir el memberSection que se crea en nuestro membersController
    membersController.appendChild(membersSection);
}

//Función para eliminar el ultimo campo de integrantes
function deleteMember(){
    const membersController = document.getElementById("membersController");
    if (membersController.lastChild){
        membersController.removeChild(membersController.lastChild);
    }
}

document.getElementById("createButton").addEventListener("click", addMembers, false);
document.getElementById("deleteButton").addEventListener("click", deleteMember, false);
