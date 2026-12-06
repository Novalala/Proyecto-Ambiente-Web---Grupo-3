document.addEventListener("DOMContentLoaded", () => {
    cargarResumenPanel();
})

async function cargarResumenPanel() {
    try {
        const respuesta = await fetch("../php/inicioAdmin.php");
        const resultado = await respuesta.json();

        if(!resultado.success) {
            alert("Error al cargar el resumen del panel: " + resultado.mensaje);
            return;
        }

        document.getElementById("cortesProgramados").textContent = resultado.resumen.programados;
        document.getElementById("cortesActivos").textContent = resultado.resumen.activos;
        document.getElementById("cortesFinalizados").textContent = resultado.resumen.finalizados;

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
        const visivilidad = corte.borrado == 1 ? "Borrador" : "Publicado";
        const estadoFormateado = corte.estado.charAt(0).toUpperCase() + corte.estado.slice(1);

        filas += "<tr>" +
            "<td>" + corte.id + "</td>" +
            "<td>" + ubicacion + "</td>" +
            "<td>" + inicio + "</td>" +
            "<td>" + fin + "</td>" +
            "<td>" + estadoFormateado + "</td>" +
            "<td>" + visivilidad + "</td>" +
        "</tr>";

        tbody.innerHTML = filas;

        if (contador) {
            contador.textContent = "Mostrando " + cortesMostrados.length + " de " + totalRegistros + " registros";
        }
    });
}