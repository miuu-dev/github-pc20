// Bloque 1: Tipos y propiedades de nodos
// Muestra por consola el nodeType y el nodeName de document.
// Muestra el nodeType y el nodeName de document.documentElement.
// Selecciona #caja y recorre todos sus childNodes, mostrando nodeType, nodeName y nodeValue de cada uno. Indica qué tipos aparecen (1, 3, 8) y por qué hay tantos nodos #text.
// Compara caja.childNodes.length con caja.children.length y explica la diferencia.

console.log("1.1. ", document.nodeType, document.nodeName);
console.log("1.2. ", document.documentElement.nodeType, document.documentElement.nodeName);

console.log("1.3. ");
let caja = document.getElementById("caja")
caja.childNodes.forEach(n => console.log(n.nodeType, n.nodeName, JSON.stringify(n.nodeValue)));

console.log("1.4. ", caja.childNodes.length, caja.children.length);



// Bloque 2: Selección clásica
// Obtén el elemento #titulo y muestra su textContent.
// Obtén todos los <p> con getElementsByTagName y muestra cuántos hay.
// Obtén los elementos con clase rojo usando getElementsByClassName.
// Busca con getElementById un id que no existe. ¿Qué devuelve?

let elemento = document.getElementById("titulo");
console.log("2.1. ", elemento.textContent);

let p = document.getElementsByTagName("p");
console.log("2.2. ", p.length);

let rojo = document.getElementsByClassName("rojo");
console.log("2.3. ", rojo);

let noExiste = document.getElementById("hola");
console.log(noExiste); // devuelve null



// Bloque 3: querySelector y querySelectorAll
// Selecciona el primer elemento con clase item.
// Selecciona todos los elementos con clase item.
// Selecciona solo los <p> con clase rojo que estén dentro de #seccion-parrafos.
// Selecciona el segundo <li> de #lista usando :nth-child.
// Selecciona el input cuyo atributo name sea email.

let item = document.querySelector(".item");
console.log("3.1. ", item);

let items = document.querySelectorAll(".item");
console.log("3.2. ", items);

let pRojo = document.querySelectorAll("#seccion-parrafos p.rojo");
console.log("3.3. ", pRojo);

let segundo = document.querySelector("#lista li:nth-child(2)");
console.log("3.4. ", segundo);

let email = document.querySelector('input[name="email"]');
console.log("3.5. ", email);



// Bloque 4: Colecciones vivas y estáticas
// Guarda en vivos el resultado de getElementsByClassName("item") y en estaticos el de querySelectorAll(".item"). Muestra la longitud de ambos.
// Crea un <li> nuevo con clase item y texto "Fresa", y añádelo a #lista con appendChild.
// Vuelve a mostrar las longitudes. ¿Cuál ha cambiado y por qué?

let vivos = document.getElementsByClassName("item");
let statics = document.getElementsByClassName(".item");
console.log("4.1. ", vivos.length, statics.length);

let nuevo = document.createElement("li");
nuevo.className = "item";
nuevo.textContent = "Fresa";
document.getElementById("lista").appendChild(nuevo);

console.log("4.1. ", vivos.length, statics.length);



// Bloque 5: Convertir a Array
// Convierte todos los <p> en un array de dos formas: con [...] y con Array.from.
// Ordena alfabéticamente los .item por su textContent y muestra solo los textos con map.
// Con filter, muestra los <li> cuyo texto tenga más de 4 letras.

let ps = document.querySelectorAll("p");
let arr1 = [...ps];
let arr2 = Array.from(ps);
console.log("5.1. ", arr1.length, arr2.length);
