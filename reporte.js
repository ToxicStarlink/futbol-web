document.addEventListener("DOMContentLoaded", () => {
    const btnPublicar = document.getElementById("btn-publicar");
    const textoPublicacion = document.getElementById("texto-publicacion");
    const imagenPublicacion = document.getElementById("imagen-publicacion");
    const listaPublicaciones = document.getElementById("lista-publicaciones");

    btnPublicar.addEventListener("click", () => {
        const texto = textoPublicacion.value.trim();
        const imagen = imagenPublicacion.files[0];

        if (texto || imagen) {
            const publicacion = document.createElement("div");
            publicacion.classList.add("publicacion");

            const encabezado = document.createElement("div");
            encabezado.classList.add("encabezado-publicacion");

            const nombreUsuario = document.createElement("span");
            nombreUsuario.textContent = "Tú";
            nombreUsuario.classList.add("nombre-usuario");
            encabezado.appendChild(nombreUsuario);

            publicacion.appendChild(encabezado);

            const contenido = document.createElement("div");
            contenido.classList.add("contenido-publicacion");

            if (texto) {
                const textoElemento = document.createElement("p");
                textoElemento.textContent = texto;
                contenido.appendChild(textoElemento);
            }

            if (imagen) {
                const imagenElemento = document.createElement("img");
                imagenElemento.src = URL.createObjectURL(imagen);
                contenido.appendChild(imagenElemento);
            }

            publicacion.appendChild(contenido);

            const acciones = document.createElement("div");
            acciones.classList.add("acciones-publicacion");

            const btnLike = document.createElement("button");
            btnLike.classList.add("btn-like");
            btnLike.textContent = "❤️ 0";
            let likeCount = 0;
            btnLike.addEventListener("click", () => {
                likeCount++;
                btnLike.textContent = `❤️ ${likeCount}`;
            });
            acciones.appendChild(btnLike);

            const btnComentarios = document.createElement("button");
            btnComentarios.classList.add("btn-comentarios");
            btnComentarios.innerHTML = "💬";
            acciones.appendChild(btnComentarios);

            const btnReportar = document.createElement("button");
            btnReportar.textContent = "Reportar";
            btnReportar.classList.add("btn-reportar");
            btnReportar.addEventListener("click", () => {
                localStorage.setItem("reporte_texto", texto || "");
                localStorage.setItem("reporte_imagen", imagen ? URL.createObjectURL(imagen) : "");
                const idSimulado = Date.now(); // En futuro puedes usar el ID real de la BD
                window.location.href = `reporte.html?id=${idSimulado}`;
            });
            acciones.appendChild(btnReportar);

            publicacion.appendChild(acciones);

            const seccionComentarios = document.createElement("div");
            seccionComentarios.classList.add("seccion-comentarios");
            seccionComentarios.style.display = "none";

            const campoComentario = document.createElement("textarea");
            campoComentario.placeholder = "Escribe un comentario...";
            campoComentario.classList.add("campo-comentario");

            const btnEnviarComentario = document.createElement("button");
            btnEnviarComentario.textContent = "Comentar";
            btnEnviarComentario.classList.add("btn-enviar-comentario");

            const listaComentarios = document.createElement("div");
            listaComentarios.classList.add("lista-comentarios");

            btnEnviarComentario.addEventListener("click", () => {
                const comentarioTexto = campoComentario.value.trim();
                if (comentarioTexto) {
                    const comentario = document.createElement("div");
                    comentario.classList.add("comentario");

                    const contenido = document.createElement("div");
                    const nombre = document.createElement("strong");
                    nombre.textContent = "Tú";
                    const texto = document.createElement("p");
                    texto.textContent = comentarioTexto;

                    contenido.appendChild(nombre);
                    contenido.appendChild(texto);
                    comentario.appendChild(contenido);
                    listaComentarios.appendChild(comentario);

                    campoComentario.value = "";
                }
            });

            seccionComentarios.appendChild(listaComentarios);
            seccionComentarios.appendChild(campoComentario);
            seccionComentarios.appendChild(btnEnviarComentario);
            publicacion.appendChild(seccionComentarios);

            btnComentarios.addEventListener("click", () => {
                seccionComentarios.style.display = seccionComentarios.style.display === "none" ? "block" : "none";
            });

            listaPublicaciones.prepend(publicacion);

            textoPublicacion.value = "";
            imagenPublicacion.value = "";
        }
    });
});
