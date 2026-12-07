/*
  notificaciones del modulo administrativo
  muestra los cortes que necesitan actualizacion y un resumen de los avisos enviados
*/

const NOMBRES_TIPO = {
    programado: "Corte programado",
    actualizacion: "Actualización",
    restablecimiento: "Restablecimiento"
};

document.addEventListener("DOMContentLoaded", () => {
    cargarNotificacionesAdmin();
});

async function cargarNotificacionesAdmin() {
    const alertas = document.getElementById("alertasCortes");
    const tabla = document.getElementById("tablaEnviadas");

    try {
        const respuesta = await fetch("../php/notificacionesAdmin.php");
        const resultado = await respuesta.json();

        if (!resultado.success) {
            alertas.innerHTML = "<p class='text-danger'>" + escaparHTML(resultado.mensaje) + "</p>";
            tabla.innerHTML = "<tr><td colspan='5' class='text-center'>Sin datos</td></tr>";
            return;
        }

        // cortes que necesitan actualizacion
        if (resultado.alertas.length === 0) {
            alertas.innerHTML = "<p class='text-muted'>No hay cortes pendientes de actualizar.</p>";
        } else {
            let html = "";
            resultado.alertas.forEach(corte => {
                const motivo = corte.estado === "programado"
                    ? "Ya pasó la hora de inicio y sigue como programado."
                    : "Ya pasó la hora estimada de restablecimiento y sigue activo.";
                html += "<div class='alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2'>" +
                    "<div><strong>#" + corte.id + " " + escaparHTML(corte.titulo) + "</strong>" +
                    " <small>(" + escaparHTML(corte.distrito_corte + ", " + corte.canton_corte) + ")</small><br>" +
                    "<small>" + motivo + "</small></div>" +
                    "<a href='editarCorte.html?id=" + corte.id + "' class='btn btn-sm btn-primary'>Actualizar</a>" +
                "</div>";
            });
            alertas.innerHTML = html;
        }

        // avisos enviados
        if (resultado.enviadas.length === 0) {
            tabla.innerHTML = "<tr><td colspan='5' class='text-center'>Todavía no se han enviado avisos.</td></tr>";
        } else {
            let filas = "";
            resultado.enviadas.forEach(aviso => {
                filas += "<tr>" +
                    "<td><a href='../ConsultarCorte/detalleCorte.html?id=" + aviso.corte_id + "&volver=../ModuloAdministrativo/notificaciones.html'>#" +
                        aviso.corte_id + " " + escaparHTML(aviso.titulo) + "</a></td>" +
                    "<td>" + (NOMBRES_TIPO[aviso.tipo] || aviso.tipo) + "</td>" +
                    "<td>" + aviso.usuarios + "</td>" +
                    "<td>" + aviso.leidas + "</td>" +
                    "<td>" + escaparHTML(aviso.fecha) + "</td>" +
                "</tr>";
            });
            tabla.innerHTML = filas;
        }
    } catch (error) {
        console.error("Error al cargar las notificaciones:", error);
        alertas.innerHTML = "<p class='text-danger'>No fue posible conectar con el servidor.</p>";
    }
}
