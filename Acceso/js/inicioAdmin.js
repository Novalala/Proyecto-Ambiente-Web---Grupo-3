document.addEventListener("DOMContentLoaded", () => {
    cargarResumenPanel();
})

async function cargarResumenPanel() {
    try {
        const respuesta = await fetch("../php/inicioAdmin.php");
        const resultado = await respuesta.json();

        if(!resultado.success) {
            if (respuesta.status === 401 || respuesta.status === 403) return;
            alert("Error al cargar el resumen del panel: " + resultado.mensaje);
            return;
        }

        document.getElementById("cortesProgramados").textContent = resultado.resumen.programados;
        document.getElementById("cortesActivos").textContent = resultado.resumen.activos;
        document.getElementById("cortesFinalizados").textContent = resultado.resumen.finalizados;
        document.getElementById("avisosPublicados").textContent = resultado.resumen.publicados;
        document.getElementById("avisosBorradores").textContent = resultado.resumen.borradores;
        renderizarAlertas(resultado.alertas);

        const ultimosCortes = resultado.cortes.slice(0, 5);
        renderizarTablaPanel(ultimosCortes, resultado.cortes.length);
    } catch (error) {
        console.error("Error al cargar el resumen del panel:", error);
    }
}

function renderizarTablaPanel(cortesMostrados, totalRegistros) {
    const tbody = document.getElementById("tablaCortes");
    const contador = document.getElementById("contadorRegistros");
    
    if (!tbody) return;

    if(cortesMostrados.length === 0) {
        tbody.innerHTML = "<tr><td colspan='6' class='text-center'>No hay cortes para mostrar.</td></tr>";
        if (contador) contador.textContent = "Mostrando 0 de 0 registros";
        return;
    }

    let filas = "";
    cortesMostrados.forEach(corte => {
        const ubicacion = corte.provincia_corte + ", " + corte.canton_corte + ", " + corte.distrito_corte;
        const inicio = corte.fecha_inicio + " " + corte.hora_inicio.slice(0, 5);
        const fin = corte.fecha_fin + " " + corte.hora_fin.slice(0, 5);
        const visivilidad = corte.publicado == 1 ? "Publicado" : "Borrador";
        const estadoFormateado = corte.estado.charAt(0).toUpperCase() + corte.estado.slice(1);

        filas += "<tr>" +
            "<td>" + corte.id + "</td>" +
            "<td>" + ubicacion + "</td>" +
            "<td>" + inicio + "</td>" +
            "<td>" + fin + "</td>" +
            // CAMBIO: se cambio el orden de estas dos columnas para que coincida con el encabezado (Visibilidad, Estado)
            "<td>" + visivilidad + "</td>" +
            "<td>" + estadoFormateado + "</td>" +
        "</tr>";

        tbody.innerHTML = filas;

        if (contador) {
            contador.textContent = "Mostrando " + cortesMostrados.length + " de " + totalRegistros + " registros";
        }
    });
}


function renderizarAlertas(alertas) {
    const contenedor = document.getElementById("alertasCortes");
    if (!contenedor) return;

    if (alertas.length === 0) {
        contenedor.innerHTML = "<p class='text-muted'>No hay cortes pendientes de actualizar.</p>";
        return;
    }

    let lista = "";
    alertas.forEach(corte => {
        const motivo = corte.estado === "programado"
            ? "Ya pasó la hora de inicio y sigue como programado."
            : "Ya pasó la hora estimada de restablecimiento y sigue activo.";

        lista += "<div class='alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2'>" +
            "<div><strong>#" + corte.id + " " + escaparHTML(corte.titulo) + "</strong><br>" +
            "<small>" + motivo + "</small></div>" +
            "<a href='editarCorte.html?id=" + corte.id + "' class='btn btn-sm btn-primary'>Actualizar</a>" +
        "</div>";
    });

    contenedor.innerHTML = lista;
}
