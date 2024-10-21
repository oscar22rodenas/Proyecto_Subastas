document.addEventListener('DOMContentLoaded', function () {
    function limitarCaracteres(idCampo, limite) {
        const campo = document.getElementById(idCampo);
        campo.addEventListener('input', function () {
            if (campo.value.length > limite) {
                campo.value = campo.value.substring(0, limite);
            }
        });
    }

    function validarNumerico(idCampo) {
        const campo = document.getElementById(idCampo);
        campo.addEventListener('input', function () {
            campo.value = campo.value.replace(/[^0-9.]/g, '');
        });
    }

    limitarCaracteres('nom', 100); 
    limitarCaracteres('descripcio-curta', 255); 
    limitarCaracteres('descripcio-llarga', 1000);
    limitarCaracteres('observacions', 255); 
    validarNumerico('preu'); 
});
