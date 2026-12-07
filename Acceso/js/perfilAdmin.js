

document.addEventListener("DOMContentLoaded", () => {
    obtenerUsuario().then(usuario => {
        document.getElementById("datoNombre").textContent = usuario.nombre;
        document.getElementById("datoRol").textContent = usuario.rol === "Admin" ? "Funcionario (Admin)" : usuario.rol;
        document.getElementById("datoZona").textContent = [usuario.distrito, usuario.canton, usuario.provincia].join(", ");
    }).catch(() => {
        document.getElementById("datoNombre").textContent = "No se pudieron cargar los datos";
    });

    document.getElementById("btnCerrarSesion").addEventListener("click", () => {
        if (confirm("¿Seguro que desea cerrar su sesión?")) {
            cerrarSesion();
        }
    });
});
