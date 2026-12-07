
const formatoFecha = new Intl.DateTimeFormat("es-CR", { day: "2-digit", month: "short", year: "numeric" });
const formatoFechaHora = new Intl.DateTimeFormat("es-CR", { dateStyle: "long", timeStyle: "short" });

function calcularDuracion(corte){
    if (!corte.fin) return null;
    const minutos = Math.round((new Date(corte.fin) - new Date(corte.inicio)) / 60000);
    if (minutos <= 0) return null;
    const h = Math.floor(minutos / 60);
    const m = minutos % 60;
    if (h === 0) return `${m} min`;
    return m ? `${h} h ${m} min` : `${h} h`;
}

function claseEstado(estado){
    switch (estado){
        case "Finalizado": return "badge-finalizado";
        case "Restablecido": return "badge-finalizado";
        case "Restablecido parcialmente": return "badge-parcial";
        case "Cancelado": return "badge-cancelado";
        default: return "badge-otro";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const filtrosForm = document.getElementById("filtrosForm");
    const filtroProvincia = document.getElementById("filtroProvincia");
    const filtroCanton = document.getElementById("filtroCanton");
    // CAMBIO: filtro nuevo de distrito
    const filtroDistrito = document.getElementById("filtroDistrito");
    const filtroDesde = document.getElementById("filtroDesde");
    const filtroHasta = document.getElementById("filtroHasta");
    const tabla = document.getElementById("tablaHistorial");
    const sinResultados = document.getElementById("sinResultados");
    const contador = document.getElementById("contadorResultados");

    const ahora = new Date();
    let historial = [];

    /*La fecha */
    const hoy = ahora.toISOString().slice(0, 10);
    filtroDesde.max = hoy;
    filtroHasta.max = hoy;

    enlazarUbicaciones(filtroProvincia, filtroCanton, filtroDistrito, {
        provincia: "Todas las provincias",
        canton: "Todos los cantones",
        distrito: "Todos los distritos"
    });

    /*tabla*/
    function renderTabla(lista){
        tabla.innerHTML = lista.map(c => {
            const duracion = calcularDuracion(c);
            return `
            <tr>
                <td data-label="Fecha">${formatoFecha.format(new Date(c.inicio))}</td>
                <td data-label="Ubicación">
                    <strong>${escaparHTML(c.distrito)}</strong><br>
                    <span class="text-muted-app small">${escaparHTML(c.canton)}, ${escaparHTML(c.provincia)}</span>
                </td>
                <td data-label="Motivo">${escaparHTML(c.motivo)}</td>
                <td data-label="Duración">${duracion ? duracion : '<span class="text-muted-app">No disponible</span>'}</td>
                <td data-label="Estado"><span class="status-badge ${claseEstado(c.estado)}">${escaparHTML(c.estado)}</span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-detalle" href="detalleCorte.html?id=${c.id}&volver=historialcortes.html">Ver detalles</a>
                </td>
            </tr>`;
        }).join("");

        sinResultados.classList.toggle("d-none", lista.length > 0);
        contador.textContent = `${lista.length} ${lista.length === 1 ? "resultado" : "resultados"}`;
    }

    /*Aplicar los filtros*/
    function filtrar(){
        const desde = filtroDesde.value ? new Date(filtroDesde.value + "T00:00") : null;
        const hasta = filtroHasta.value ? new Date(filtroHasta.value + "T23:59") : null;

        const resultado = historial.filter(c => {
            const fecha = new Date(c.inicio);
            if (filtroProvincia.value && String(c.provincia_id) !== filtroProvincia.value) return false;
            if (filtroCanton.value && String(c.canton_id) !== filtroCanton.value) return false;
            if (filtroDistrito.value && String(c.distrito_id) !== filtroDistrito.value) return false;
            if (desde && fecha < desde) return false;
            if (hasta && fecha > hasta) return false;
            return true;
        });
        renderTabla(resultado);
    }

    filtrosForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const rangoInvalido = filtroDesde.value && filtroHasta.value && filtroHasta.value < filtroDesde.value;
        filtroHasta.classList.toggle("is-invalid", Boolean(rangoInvalido));
        if (rangoInvalido) return;
        filtrar();
    });

    document.getElementById("btnLimpiar").addEventListener("click", () => {
        filtrosForm.reset();
        llenarCantones("", filtroCanton, "Todos los cantones");
        llenarDistritos("", filtroDistrito, "Todos los distritos");
        filtroHasta.classList.remove("is-invalid");
        renderTabla(historial);
    });


    fetch("../php/historialCortes.php")
        .then(respuesta => respuesta.json())
        .then(resultado => {
            if (!resultado.success) throw new Error(resultado.mensaje);
            historial = resultado.cortes.sort((a, b) => new Date(b.inicio) - new Date(a.inicio));
            renderTabla(historial);
        })
        .catch(error => {
            console.error(error);
            contador.textContent = "No se pudo cargar el historial";
            sinResultados.classList.remove("d-none");
        });
});
