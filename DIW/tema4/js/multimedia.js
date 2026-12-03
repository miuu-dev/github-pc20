
// codigo js para obtener el video
const video = document.getElementById("miVideo");


// codigo js para los controles del video
document.getElementById("btnPlay").addEventListener("click", () => video.play());

document.getElementById("btnPause").addEventListener("click", () => video.pause());

document.getElementById("btnReset").addEventListener("click", () => {
    video.pause();
    video.currentTime = 0;
});


// codigo para el control de volumen y velocidad
document.getElementById("volumen").addEventListener("input", (event) => {
    video.volume = Number(event.target.value);
});

document.getElementById("velocidad").addEventListener("input", (event) => {
    video.playbackRate = Number(event.target.value);
});