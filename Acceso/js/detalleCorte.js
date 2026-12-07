
const PAGINAS_VOLVER = [
    "interrupciones.html",
    "historialcortes.html",
    "../Perfil/inicioUsuario.html",
    "../Perfil/notificaciones.html",
    "../ModuloAdministrativo/gestionCortes.html",
    "../ModuloAdministrativo/inicioAdmin.html",
    "../ModuloAdministrativo/notificaciones.html"
];

const formatoFechaHoraDetalle = new Intl.DateTimeFormat("es-CR", { dateStyle: "long", timeStyle: "short" });

function fechaBonita(texto){
    // la base de datos devuelve "2026-12-06 10:00:00", se cambia el espacio por T para que Date lo entienda
    const fecha = new Date(String(texto).replace(" ", "T"));
    if (isNaN(fecha)) return "—";
    return formatoFechaHoraDetalle.format(fecha);
}

function claseDelEstado(estado){
    if (estado === "activo") return "badge-activo";
    if (estado === "programado") return "badge-programado";
    return "badge-finalizado";
}

document.addEventListener("DOMContentLoaded", () => {
    const parametros = new URLSearchParams(window.location.search);
    const id = parametros.get("id");
    const volver = parametros.get("volver") || "";

    const mensajeDetalle = document.getElementById("mensajeDetalle");
    const contenido = document.getElementById("contenidoDetalle");
    const formComentario = document.getElementById("formComentario");
    const comentario = document.getElementById("comentario");
    const mensajeComentario = document.getElementById("mensajeComentario");
    const btnComentar = document.getElementById("btnComentar");

    // boton de regresar: solo si la pagina esta en la lista
    const paginaVolver = volver.split("?")[0];
    if (PAGINAS_VOLVER.includes(paginaVolver)){
        document.getElementById("btnRegresar").href = volver;
    }

    if (!id || !/^\d+$/.test(id)){
        mensajeDetalle.textContent = "No se indicó cuál corte mostrar.";
        mensajeDetalle.classList.remove("d-none");
        return;
    }

    /*Pinta los comentarios*/
    function mostrarComentarios(lista){
        const ul = document.getElementById("listaComentarios");
        ul.innerHTML = lista.map(c => `
            <li class="comment-item">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <strong>${escaparHTML(c.nombre)}</strong>
                    <small class="text-muted-app">${fechaBonita(c.fecha)}</small>
                </div>
                <p class="mb-0">${escaparHTML(c.comentario)}</p>
            </li>`).join("");
        document.getElementById("sinComentarios").classList.toggle("d-none", lista.length > 0);
    }

    /*Carga toda la informacion del corte*/
    function cargarDetalle(){
        return fetch("../php/detalleCorte.php?id=" + id)
            .then(respuesta => respuesta.json())
            .then(resultado => {
                if (!resultado.success){
                    mensajeDetalle.textContent = resultado.mensaje;
                    mensajeDetalle.classList.remove("d-none");
                    return;
                }

                const c = resultado.corte;
                const inicio = c.fecha_inicio + "T" + c.hora_inicio.slice(0, 5);
                const fin = c.fecha_fin + "T" + c.hora_fin.slice(0, 5);

                document.title = c.titulo + " - Cortes de Agua";
                document.getElementById("codigoCorte").textContent = "Corte #" + c.id;
                document.getElementById("tituloCorte").textContent = c.titulo;

                const estado = document.getElementById("estadoCorte");
                estado.textContent = c.estado.charAt(0).toUpperCase() + c.estado.slice(1);
                estado.className = "status-badge " + claseDelEstado(c.estado);

                document.getElementById("datoProvincia").textContent = c.provincia_corte;
                document.getElementById("datoCanton").textContent = c.canton_corte;
                document.getElementById("datoDistrito").textContent = c.distrito_corte;
                document.getElementById("datoComunidades").textContent = c.comunidades || "Todo el distrito";
                document.getElementById("datoInicio").textContent = fechaBonita(inicio);
                document.getElementById("datoFin").textContent = fechaBonita(fin);
                document.getElementById("datoMotivo").textContent = c.razon;
                document.getElementById("datoActualizacion").textContent = fechaBonita(c.fecha_actualizacion);

                // si ya finalizo la hora ya no es estimada, si no se aclara que es una estimacion
                const finalizado = c.estado === "finalizado";
                document.getElementById("etiquetaFin").textContent = finalizado ? "Restablecimiento" : "Restablecimiento estimado";
                document.getElementById("notaEstimado").classList.toggle("d-none", finalizado);

                if (c.observaciones){
                    document.getElementById("datoObservaciones").textContent = c.observaciones;
                    document.getElementById("bloqueObservaciones").classList.remove("d-none");
                }

                if (resultado.actualizaciones.length > 0){
                    document.getElementById("listaActualizaciones").innerHTML = resultado.actualizaciones.map(a => `
                        <li><small class="text-muted-app">${fechaBonita(a.fecha)}</small><br>${escaparHTML(a.descripcion)}</li>`).join("");
                    document.getElementById("bloqueActualizaciones").classList.remove("d-none");
                }

                document.getElementById("avisoBorrador").classList.toggle("d-none", c.publicado == 1);
                formComentario.classList.toggle("d-none", !resultado.puedeComentar);
                mostrarComentarios(resultado.comentarios);
                contenido.classList.remove("d-none");
            })
            .catch(error => {
                console.error(error);
                mensajeDetalle.textContent = "No fue posible conectar con el servidor.";
                mensajeDetalle.classList.remove("d-none");
            });
    }

    /*Enviar un comentario*/
    formComentario.addEventListener("submit", async (e) => {
        e.preventDefault();
        mensajeComentario.classList.add("d-none");

        if (comentario.value.trim() === ""){
            comentario.classList.add("is-invalid");
            return;
        }
        comentario.classList.remove("is-invalid");

        const datos = new FormData();
        datos.append("corte_id", id);
        datos.append("comentario", comentario.value.trim());

        btnComentar.disabled = true;
        try {
            const respuesta = await fetch("../php/comentarios.php", { method: "POST", body: datos });
            const resultado = await respuesta.json();
            mostrarMensaje(mensajeComentario, resultado.mensaje, resultado.success ? "success" : "danger");
            if (resultado.success){
                comentario.value = "";
                cargarDetalle();
            }
        } catch (error) {
            mostrarMensaje(mensajeComentario, "No fue posible conectar con el servidor.", "danger");
        } finally {
            btnComentar.disabled = false;
        }
    });

    comentario.addEventListener("input", () => comentario.classList.remove("is-invalid"));

    cargarDetalle();
});
