# Práctica: Componentes multimedia

**Duración estimada:** 2 h – 2 h 30 min · **Sin apuntes** (consúltalos solo al final para corregir)

## Estructura del proyecto

```
practica_multimedia/
├── index.html          ← estructura ya preparada; escribe donde ponga TODO
├── css/estilos.css     ← escribe donde ponga TODO C1..C9
├── js/multimedia.js    ← escribe donde ponga TODO J1..J18
├── imagenes/           (paisaje.jpg, paisaje.webp, portada.webp)
├── audio/              (podcast.mp3, podcast.ogg, efecto.mp3)
├── videos/             (presentacion.mp4, presentacion.webm)
└── subtitulos/         ← aquí crearás es.vtt
```

## Reparto de tiempo orientativo

| Bloque | Qué se hace | Tiempo |
|---|---|---|
| 1. Imagen | HTML (TODO 1.1 y 1.2) + CSS C1 | 20 min |
| 2. Audio | HTML (2.1, 2.2) + JS J1–J5 | 30 min |
| 3. Vídeo | HTML (3.1) + subtítulos (3.2) + CSS C2 + JS J6–J14 | 50 min |
| 4. iframe | HTML (4.1) + CSS C3 | 10 min |
| 5. Animaciones | CSS C4–C9 + HTML 5.3 + JS J15–J18 | 30 min |
| Revisión | Probar todo en el navegador | 10–15 min |

## Tarea extra del bloque 3 (TODO 3.2)

Crea `subtitulos/es.vtt` con Visual Studio Code con estos tres subtítulos:

- de 00:00:01.000 a 00:00:04.000 → "Bienvenidos a este tutorial de HTML5."
- de 00:00:05.000 a 00:00:08.000 → "Hoy aprenderemos a incorporar vídeos."
- de 00:00:09.000 a 00:00:11.000 → "También veremos cómo añadir subtítulos."

## Checklist final (marca antes de terminar)

- [ ] La imagen no se desborda al reducir la ventana
- [ ] La atribución tiene título, autor, fuente, licencia y modificación
- [ ] El audio se controla con TUS botones (sin `controls`) y el volumen funciona
- [ ] Se ve el tiempo del audio actualizándose
- [ ] El vídeo muestra el poster antes de reproducirse
- [ ] Aparecen los subtítulos
- [ ] Play/Pausa cambia el texto del botón
- [ ] Reiniciar vuelve al segundo 0
- [ ] Silenciar alterna su texto
- [ ] Volumen y velocidad funcionan (valores con `Number()`)
- [ ] Al acabar el vídeo sale "Fin del vídeo"
- [ ] La pelota rebota y el mensaje aparece/desaparece
- [ ] Al pulsar "Iniciar animación" el texto se desplaza y suena el efecto
- [ ] Puedes volver a pulsar el botón y se repite (se quitó la clase al terminar)

## Cómo probarlo

Abre `index.html` en el navegador (o con Live Server en VS Code) y abre la consola (F12) para ver errores.
