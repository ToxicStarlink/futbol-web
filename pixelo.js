// Esperar a que cargue el DOM
document.addEventListener("DOMContentLoaded", () => {
    const listaPublicaciones = document.getElementById("lista-publicaciones");

    // Cargar publicaciones desde el servidor (HTML renderizado por PHP)
    fetch("cargar_publicaciones.php")
        .then(res => res.text())
        .then(html => {
            listaPublicaciones.innerHTML = html;

            // Activar botones de comentarios
            const botonesComentarios = document.querySelectorAll(".btn-comentarios");
            botonesComentarios.forEach((boton, index) => {
                boton.addEventListener("click", () => {
                    const seccion = document.querySelectorAll(".seccion-comentarios")[index];
                    if (seccion) {
                        seccion.style.display = seccion.style.display === "none" ? "block" : "none";
                    }
                });
            });

            // Activar botones de "Me gusta"
            const botonesLike = document.querySelectorAll(".btn-like");
            botonesLike.forEach((boton) => {
                let contador = 0;
                boton.addEventListener("click", () => {
                    contador++;
                    boton.textContent = `❤️ ${contador}`;
                });
            });

            // Activar botones de "Reportar"
            const botonesReportar = document.querySelectorAll(".btn-reportar");
            botonesReportar.forEach((boton) => {
                const idPublicacion = boton.dataset.id; // Asumimos que el botón tiene data-id
                    btnReportar.addEventListener("click", () => {
                    // Guardar contenido antes de ir a la página de reporte
                        sessionStorage.setItem("reporte_texto", texto || "");
                        sessionStorage.setItem("reporte_imagen", imagen ? URL.createObjectURL(imagen) : "");
                    window.location.href = "reporte.html";
                });
            });
        })
        .catch(error => {
            console.error("Error al cargar publicaciones:", error);
        });
});