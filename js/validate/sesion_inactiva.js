    const maxInactividad = 20 * 60 * 1000; // 20 minutos en milisegundos
    let timeout;

    function reiniciarTemporizador() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            window.location.href = '../class/cerrar_sesion.php?expirada=1';
        }, maxInactividad);
    }

    window.onload = reiniciarTemporizador;
    document.onmousemove = reiniciarTemporizador;
    document.onkeydown = reiniciarTemporizador;