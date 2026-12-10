const boton = document.getElementById('btn-activar');
const texto = document.getElementById('texto-animado');
const audio = document.getElementById('sonido-alerta');

boton.addEventListener('click', () => {
    // Reinicia el sonido si ya estaba sonando y lo reproduce
    audio.currentTime = 0;
    audio.play();

    // Activa la animación en el texto
    texto.classList.add('parpadeo-activo');
});

// Cuando termina de sonar meep.mp3, detiene la animación automáticamente
audio.addEventListener('ended', () => {
    texto.classList.remove('parpadeo-activo');
});