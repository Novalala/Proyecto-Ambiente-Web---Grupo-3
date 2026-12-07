/*
  validacion del formulario de cortes (registrar y editar)
  revisa los campos obligatorios y que la fecha de restablecimiento sea despues del inicio
*/
function validarFormularioCorte() {
    const form = document.getElementById("formCorte");
    let valido = true;

    form.querySelectorAll("[required]").forEach(campo => {
        const vacio = campo.value.trim() === "";
        campo.classList.toggle("is-invalid", vacio);
        if (vacio) valido = false;
    });

    if (!valido) {
        alert("Complete todos los campos obligatorios.");
        return false;
    }

    const inicio = new Date(document.getElementById("fechaInicio").value + "T" + document.getElementById("horaInicio").value);
    const fin = new Date(document.getElementById("fechaFin").value + "T" + document.getElementById("horaFin").value);

    if (fin <= inicio) {
        document.getElementById("fechaFin").classList.add("is-invalid");
        document.getElementById("horaFin").classList.add("is-invalid");
        alert("La fecha de restablecimiento debe ser posterior a la fecha de inicio.");
        return false;
    }

    return true;
}
// cuando el usuario corrige un campo se le quita el borde rojo
document.addEventListener("input", function (e) {
    if (e.target.classList && e.target.classList.contains("is-invalid")) {
        e.target.classList.remove("is-invalid");
    }
});
