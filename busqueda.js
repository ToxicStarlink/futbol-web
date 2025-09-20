// Seleccionar elementos del DOM
const campoBusqueda = document.getElementById("campo-busqueda");
const btnBuscar = document.getElementById("btn-buscar");

// Función para simular la búsqueda
btnBuscar.addEventListener("click", () => {
    const query = campoBusqueda.value.trim();

    if (query) {
        alert(`Buscando: ${query}`);
    } else {
        alert("Por favor, ingresa un término de búsqueda.");
    }
});