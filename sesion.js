// Mostrar/ocultar contraseña
const ojoContrasena = document.getElementById("ojo-contrasena");
const contrasenaInput = document.getElementById("contrasena");

ojoContrasena.addEventListener("click", () => {
    if (contrasenaInput.type === "password") {
        contrasenaInput.type = "text";
        ojoContrasena.textContent = "👁️";
    } else {
        contrasenaInput.type = "password";
        ojoContrasena.textContent = "👁️";
    }
});

// Validar correo electrónico
const correoInput = document.getElementById("correo");
const avisoCorreo = document.getElementById("aviso-correo");

correoInput.addEventListener("input", () => {
    if (correoInput.value.includes("@")) {
        avisoCorreo.style.display = "none"; // Oculta el aviso si el correo es válido
    } else {
        avisoCorreo.style.display = "block"; // Muestra el aviso si el correo no es válido
    }
});

// Validar formulario al enviar
const formularioSesion = document.getElementById("formulario-sesion");

formularioSesion.addEventListener("submit", (event) => {
    if (!correoInput.value.includes("@")) {
        event.preventDefault(); // Evita que el formulario se envíe
        alert("Por favor, ingresa un correo electrónico válido.");
    } else {
        alert("Inicio de sesión exitoso."); // Simula un inicio de sesión exitoso
    }
});