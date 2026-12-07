

const formatoFechaCorta = new Intl.DateTimeFormat("es-CR", { day: "2-digit", month: "2-digit", year: "numeric" });
const formatoHora = new Intl.DateTimeFormat("es-CR", { hour: "numeric", minute: "2-digit" });

// convierte "2026-12-06" y "08:00:00" en un Date
function crearFecha(fecha, hora){
    return new Date(fecha + "T" + hora.slice(0, 5));
}

// ej. 4 horas, 1 h 30 min, 2 dias
function textoDuracion(inicio, fin){
    const minutos = Math.round((fin - inicio) / 60000);
    if (minutos <= 0) return "No disponible";
    const horas = Math.floor(minutos / 60);
    const resto = minutos % 60;
    if (horas === 0) return resto + " min";
    if (resto === 0) return horas + (horas === 1 ? " hora" : " horas");
    return horas + " h " + resto + " min";
}

function nombreEstado(estado){
    return estado.charAt(0).toUpperCase() + estado.slice(1);
}

// arma una tarjeta igual a las que estaban de ejemplo en el html
function crearTarjeta(corte){
    const inicio = crearFecha(corte.fecha_inicio, corte.hora_inicio);
    const fin = crearFecha(corte.fecha_fin, corte.hora_fin);
    const numero = String(corte.id).padStart(3, "0");
    const ubicacion = corte.provincia_corte + ", " + corte.canton_corte + ", " + corte.distrito_corte;

    // si el corte dura varios dias se muestran las dos fechas
    let fecha = formatoFechaCorta.format(inicio);
    if (corte.fecha_fin !== corte.fecha_inicio){
        fecha += " al " + formatoFechaCorta.format(fin);
    }

    return `
        <div class="col-md-6 col-lg-4">
            <div class="card tarjeta-corte h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="estado estado-${escaparHTML(corte.estado)}">${nombreEstado(corte.estado)}</span>
                        <small class="text-muted">Corte #${numero}</small>
                    </div>
                    <h5 class="card-title"><strong>${escaparHTML(corte.titulo)}</strong></h5>
                    <p class="detalle-corte">
                        <strong>Ubicación:</strong>
                        ${escaparHTML(ubicacion)}
                    </p>
                    <p class="detalle-corte">
                        <strong>Fecha:</strong>
                        ${fecha}
                    </p>
                    <p class="detalle-corte">
                        <strong>Horario:</strong>
                        ${formatoHora.format(inicio)} - ${formatoHora.format(fin)}
                    </p>
                    <p class="detalle-corte">
                        <strong>Motivo:</strong>
                        ${escaparHTML(corte.razon)}
                    </p>
                    <p class="detalle-corte">
                        <strong>Duración estimada:</strong>
                        ${textoDuracion(inicio, fin)}
                    </p>
                    <a href="../ConsultarCorte/detalleCorte.html?id=${corte.id}&volver=../Perfil/inicioUsuario.html" class="stretched-link link-tarjeta">Ver detalles</a>
                </div>
            </div>
        </div>`;
}

document.addEventListener("DOMContentLoaded", () => {
    const contenedorCortes = document.getElementById("cortesZona");
    const listaProximos = document.getElementById("avisosProximos");

    fetch("../php/inicioUsuario.php")
        .then(respuesta => respuesta.json())
        .then(resultado => {
            if (!resultado.success) throw new Error(resultado.mensaje);

            // saludo con el primer nombre
            const primerNombre = (resultado.nombre || "").split(" ")[0];
            if (primerNombre){
                document.getElementById("saludo").textContent = "¡Hola, " + primerNombre + "! Bienvenido a Cortes de Agua Costa Rica";
            }

            // resumen
            document.getElementById("totalProgramados").textContent = resultado.resumen.programados;
            document.getElementById("totalActivos").textContent = resultado.resumen.activos;
            document.getElementById("totalFinalizados").textContent = resultado.resumen.finalizados;

            // zona del usuario
            const zona = resultado.zona;
            document.getElementById("zonaUsuario").textContent = zona.provincia + ", " + zona.canton + ", " + zona.distrito;

            // tarjetas de cortes en mi zona
            if (resultado.cortesZona.length === 0){
                contenedorCortes.innerHTML = '<p class="text-muted">No hay cortes registrados en tu zona por ahora.</p>';
            } else {
                contenedorCortes.innerHTML = resultado.cortesZona.map(crearTarjeta).join("");
            }

            // avisos proximos
            if (resultado.proximos.length === 0){
                listaProximos.innerHTML = '<li class="text-muted">No hay cortes programados en los próximos 7 días.</li>';
            } else {
                listaProximos.innerHTML = resultado.proximos.map(corte => {
                    const inicio = crearFecha(corte.fecha_inicio, corte.hora_inicio);
                    return `
                        <li>
                            <a href="../ConsultarCorte/detalleCorte.html?id=${corte.id}&volver=../Perfil/inicioUsuario.html">
                                ${escaparHTML(corte.titulo)}
                            </a>
                            <small class="d-block text-muted">
                                ${formatoFechaCorta.format(inicio)} a las ${formatoHora.format(inicio)} · ${escaparHTML(corte.distrito_corte)}, ${escaparHTML(corte.canton_corte)}
                            </small>
                        </li>`;
                }).join("");
            }
        })
        .catch(error => {
            console.error(error);
            contenedorCortes.innerHTML = '<p class="text-danger">No se pudo cargar la información. Intenta recargar la página.</p>';
            listaProximos.innerHTML = "";
        });
});
