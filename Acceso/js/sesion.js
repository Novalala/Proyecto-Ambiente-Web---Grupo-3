
let usuarioPromesa = null;

/*Obtiene los datos del usuario con sesion iniciada*/
function obtenerUsuario(){
    if (!usuarioPromesa){
        usuarioPromesa = fetch("../php/obtenerUsuario.php")
            .then(respuesta => respuesta.json())
            .then(resultado => {
                if (!resultado.success) throw new Error(resultado.mensaje);
                return resultado.usuario;
            })
            .catch(error => {
                usuarioPromesa = null;
                throw error;
            });
    }
    return usuarioPromesa;
}

/*Guarda los datos personales (NO incluye las preferencias de notificacion)*/
function guardarPerfil(datos){
    const formData = new FormData();
    for (const campo in datos){
        formData.append(campo, datos[campo]);
    }

    return fetch("../php/actualizarPerfil.php", { method: "POST", body: formData })
        .then(respuesta => respuesta.json())
        .then(resultado => {
            usuarioPromesa = null;
            return { ok: resultado.success, mensaje: resultado.mensaje };
        });
}

/*Guarda solo las preferencias de notificacion*/
function guardarPreferencias(preferencias){
    const formData = new FormData();
    formData.append("alertasActivas", preferencias.alertasActivas ? "1" : "0");
    formData.append("programados", preferencias.tipos.programados ? "1" : "0");
    formData.append("activos", preferencias.tipos.activos ? "1" : "0");
    formData.append("restablecimiento", preferencias.tipos.restablecimiento ? "1" : "0");
    formData.append("web", preferencias.canales.web ? "1" : "0");
    formData.append("correo", preferencias.canales.correo ? "1" : "0");
    formData.append("zonas", JSON.stringify(preferencias.zonas));

    return fetch("../php/guardarNotificaciones.php", { method: "POST", body: formData })
        .then(respuesta => respuesta.json())
        .then(resultado => {
            usuarioPromesa = null;
            return { ok: resultado.success, mensaje: resultado.mensaje };
        });
}

/*Cierra la sesion y regresa al login*/
function cerrarSesion(){
    fetch("../php/logout.php")
        .catch(error => console.error(error))
        .finally(() => {
            window.location.href = "../Login/login.html";
        });
}

/*Muestra un mensaje de exito o error en un div .alert*/
function mostrarMensaje(div, texto, tipo){
    div.className = `alert alert-${tipo}`;
    div.textContent = texto;
    div.scrollIntoView({ behavior: "smooth", block: "nearest" });
}


function verificarSesion(modulo){
    return obtenerUsuario()
        .then(usuario => {
            if (modulo === "admin" && usuario.rol !== "Admin"){
                window.location.href = "../Perfil/inicioUsuario.html";
                return usuario;
            }

            const modoAdmin = document.getElementById("navModoAdmin");
            if (modoAdmin && usuario.rol === "Admin"){
                modoAdmin.classList.remove("d-none");
            }

            const noLeidas = document.getElementById("navNoLeidas");
            if (noLeidas && usuario.no_leidas > 0){
                noLeidas.textContent = usuario.no_leidas;
                noLeidas.classList.remove("d-none");
            }

            return usuario;
        })
        .catch(() => {
            window.location.href = "../Login/login.html";
        });
}

document.addEventListener("DOMContentLoaded", () => {
    const modulo = document.body.dataset.modulo;
    if (modulo) verificarSesion(modulo);
});
