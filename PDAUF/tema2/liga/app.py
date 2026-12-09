from flask import Flask, flash, redirect, render_template, request, url_for
import os
import mysql.connector

app = Flask(__name__)
app.secret_key = "ligaFlaskClase"  # Cambia esto a una clave secreta segura

DB_CONFIG = {
    "host": "localhost",  # o "localhost"
    "port": 41064,
    "user": "miuu",
    "password": "daw2007_",
    "database": "liga"
}

# funciones auxiliares que se usarán si o si varias veces en la app, por eso las pongo en app.py para que estén disponibles en todo el proyecto
def get_db():
    return mysql.connector.connect(**DB_CONFIG)

def consultar(sql, params=(), uno=False):
    # Ejecuta un select. devuelve diccionario gracias a diccionario = True
    conn = get_db()
    cursor = conn.cursor(dictionary=True)
    try:
        cursor.execute(sql, params)
        return cursor.fetchone() if uno else cursor.fetchall()
    except Exception as e:
            conn.rollback()
            raise e
    finally: # siempre tendrá el cursor.close() y conn.close() aunque haya un error
        cursor.close()
        conn.close()

def ejecutar(sql, params=()):
    #Ejecuta insert, update o delete confirmando los cambios con commit()
    conn = get_db()
    cursor = conn.cursor()
    try:
        cursor.execute(sql, params)
        conn.commit()
    except Exception as e:
        conn.rollback()
        raise e
    finally:
        cursor.close()
        conn.close()
        
def actualizar_resultado_partido(id_local, id_visitante, goles_local, goles_visitante):
    if goles_local > goles_visitante:
        puntos_local, puntos_visitante = 3, 0
    elif goles_local < goles_visitante:
        puntos_local, puntos_visitante = 0, 3
    else:
        puntos_local, puntos_visitante = 1, 1

    conn = get_db()
    cursor = conn.cursor()

    try:
        sql = """
            update equipos
            set puntos = puntos + %s,
                golesFavor = golesFavor + %s,
                golesContra = golesContra + %s
            where id = %s
        """
        cursor.execute(sql, (puntos_local, goles_local, goles_visitante, id_local))
        cursor.execute(sql, (puntos_visitante, goles_visitante, goles_local, id_visitante))
        conn.commit()
    except Exception as e:
        conn.rollback()
        raise e
    finally:
        cursor.close()
        conn.close()


# ruta principal: /
# carga la clasificación de equipos por puntos, diferencia de goles y nombre.
# si la url incluye el parámetro de consulta ?editar=<id>, se busca ese equipo en la bbdd para poder cargarlo en el formulario de edición.
# muestra un aviso flash y renderiza 'index.html' con la lista de equipos y el equipo a editar (si existe)
@app.route('/')
def index():
    equipos = consultar("select * from equipos order by puntos desc, (golesFavor - golesContra) desc, nombre asc")
    equipo = None
    editar_id = request.args.get('editar', type=int)
    if editar_id:
        equipo = consultar("select * from equipos where id = %s", (editar_id,), uno=True)
        if equipo is None:
            flash("El equipo que quieres editar no existe", "warning")

    return render_template('index.html', equipos=equipos, equipo=equipo)



# ruta para editar un equipo por su id ('/editar/<int:id>')
# si la petición es GET, redirige a la vista principal
# si la petición es POST, se lee y validan los campos del formulario; si falta alguno, muestra un error flash
# y vuelve al formulario de ese equipo. si todo es válido, actualiza el registro en la tabla 'equipos' y muestra un mensaje flash de éxito, redirigiendo a la vista principal.
@app.route('/editar/<int:id>', methods=['GET', 'POST'])
def editar(id):
    if request.method == 'POST':
        nombre = request.form.get('nombre', '').strip()
        puntos = request.form.get('puntos', type=int)
        goles_favor = request.form.get('goles_a_favor', type=int)
        goles_contra = request.form.get('goles_en_contra', type=int)

        if not nombre or None in (puntos, goles_favor, goles_contra):
            flash("Revisa todos los campos del formulario.", "danger")
            return redirect(url_for('index', editar=id))

        ejecutar(
            """
            update equipos
            set nombre = %s, puntos = %s, golesFavor = %s, golesContra = %s
            where id = %s
            """,
            (nombre, puntos, goles_favor, goles_contra, id)
        )
        flash("Equipo actualizado correctamente.", "success")
        return redirect(url_for('index'))

    return redirect(url_for('index', editar=id))


# ruta para eliminar un equipo por su id ('/eliminar/<int:id>')
# primero consulta si existe el equipo en 'equipos'; si no existe, muestra un aviso flash y redirige a 'index'
# si existe, borra el registro de la bbdd, muestra un mensaje flash de éxito y redirige a la vista principal.
@app.route('/eliminar/<int:id>', methods=['GET', 'POST'])
def eliminar(id):
    equipo = consultar("select id, nombre from equipos where id = %s", (id,), uno=True)
    if equipo is None:
        flash("El equipo que quieres eliminar no existe.", "warning")
        return redirect(url_for('index'))

    ejecutar("delete from equipos where id = %s", (id,))
    flash(f"Equipo '{equipo['nombre']}' eliminado correctamente.", "success")
    return redirect(url_for('index'))

# Define la ruta '/partido' y permite dos tipos de peticiones HTTP:
# - GET: cuando el usuario entra a la página para ver el formulario vacío.
# - POST: cuando el usuario pulsa el botón "Guardar" y envía los datos del formulario.
@app.route('/partido', methods=['GET', 'POST'])
def partido():
    # Consulta todos los equipos (solo id y nombre) ordenados alfabéticamente.
    # Se hace fuera del 'if' porque tanto si entra por GET como si falla una validación en POST,
    # necesitamos volver a pintar los <select> desplegables con la lista de equipos.
    equipos = consultar("select id, nombre from equipos order by nombre asc")
    
    # Comprueba si el usuario ha enviado el formulario (petición POST)
    if request.method == 'POST':
        # Recoge los valores enviados desde los atributos 'name' del HTML.
        # 'type=int' intenta convertir el texto recibido a número entero automáticamente;
        # si el campo venía vacío o no era un número válido, devuelve None.
        id_local = request.form.get('equipo_local', type=int)
        id_visitante = request.form.get('equipo_visitante', type=int)
        goles_local = request.form.get('goles_local', type=int)
        goles_visitante = request.form.get('goles_visitante', type=int)
        
        # 1ª VALIDACIÓN: Comprueba si alguno de los 4 campos llegó vacío o inválido (None).
        if None in (id_local, id_visitante, goles_local, goles_visitante):
            flash("Debes seleccionar ambos equipos e indicar los goles", "danger")
            return render_template('partido.html', equipos=equipos)
        
        # 2ª VALIDACIÓN: Evita que se registre un partido de un equipo contra sí mismo.
        if id_local == id_visitante:
            flash("Un equipo no puede jugar contra sí mismo", "warning")
            return render_template('partido.html', equipos=equipos)
        
        # 3ª VALIDACIÓN: Impide introducir resultados con goles negativos (ej. -1).
        if goles_local < 0 or goles_visitante < 0:
            flash("Los goles no pueden ser negativos", "danger")
            return render_template('partido.html', equipos=equipos)
        
        # 4ª VALIDACIÓN: Verifica en la base de datos que ambos IDs existen realmente
        # (por si alguien manipuló el HTML desde el navegador) y aprovecha para traer sus nombres.
        local = consultar("select id, nombre from equipos where id = %s", (id_local,), uno=True)
        visitante = consultar("select id, nombre from equipos where id = %s", (id_visitante,), uno=True)
        
        # Si alguno de los dos no se encontró en la tabla 'equipos', corta y avisa.
        if local is None or visitante is None:
            flash("Uno de los equipos seleccionados no existe", "danger")
            return render_template('partido.html', equipos=equipos)
        
        # Si ha pasado todas las validaciones, llama a la función que suma puntos y goles en MySQL.
        actualizar_resultado_partido(id_local, id_visitante, goles_local, goles_visitante)
        
        # Guarda un mensaje temporal de confirmación usando los nombres obtenidos de la BBDD.
        flash(f"Partido registrado: {local['nombre']} {goles_local} - {goles_visitante} {visitante['nombre']}", "success")
        
        # Redirige a la ruta principal ('/') aplicando el patrón Post/Redirect/Get
        # (así, si el usuario recarga la página con F5, no se vuelve a enviar el partido duplicado).
        return redirect(url_for('index'))

    # Si la petición fue GET (primera vez que abre /partido), simplemente muestra el formulario.
    return render_template('partido.html', equipos=equipos)


# Define la ruta '/nuevo' y permite dos métodos HTTP:
# - GET: muestra el formulario vacío para dar de alta un equipo nuevo.
# - POST: recibe y procesa los datos cuando el usuario envía el formulario.
@app.route('/nuevo', methods=['GET', 'POST'])
def nuevo():
    # Comprueba si el usuario ha pulsado el botón de enviar (petición POST)
    if request.method == 'POST':
        # Recoge los valores enviados desde los atributos 'name' de 'nuevo.html'.
        # .strip() elimina espacios en blanco sobrantes al principio y al final del nombre.
        nombre = request.form.get('nombre', '').strip()
        
        # 'type=int' convierte el texto del formulario a número entero.
        # 'default=0' asigna 0 automáticamente si el usuario deja el campo vacío o inválido.
        puntos = request.form.get('puntos', default=0, type=int)
        goles_favor = request.form.get('golesFavor', default=0, type=int)
        goles_contra = request.form.get('golesContra', default=0, type=int)
        
        # 1ª VALIDACIÓN: Comprueba que el nombre no esté vacío (cadena vacía es False en Python).
        if not nombre:
            flash("El nombre del equipo es obligatorio.", "danger")
            return render_template('nuevo.html')
        
        # 2ª VALIDACIÓN: Evita que se den de alta equipos con puntos o goles negativos.
        if puntos < 0 or goles_contra < 0 or goles_favor < 0:
            flash("Los puntos y goles deben ser positivos", "danger")
            return render_template('nuevo.html')
        
        # 3ª VALIDACIÓN: Consulta en MySQL si ya existe un registro con ese mismo nombre
        # ('uno=True' devuelve un solo diccionario si lo encuentra, o None si está libre).
        existe = consultar("select id from equipos where nombre = %s", (nombre,), uno = True)
        if existe is not None:
            flash(f"Ya existe un equipo llamado '{nombre}'", "warning")
            return render_template('nuevo.html')
        
        # Si pasa todas las validaciones, inserta el nuevo equipo en la tabla 'equipos'.
        # Se usan marcadores '%s' y una tupla de parámetros para evitar inyección SQL.
        ejecutar(""" 
                insert into equipos (nombre, puntos, golesFavor, golesContra)
                values (%s, %s, %s, %s)
                """, (nombre, puntos, goles_favor, goles_contra))
        
        # Muestra un aviso flash de éxito en la siguiente pantalla
        flash(f"Equipo '{nombre}' añadido correctamente", "success")
        
        # Redirige a la vista principal ('/') siguiendo el patrón Post/Redirect/Get
        # para que al recargar la página no se vuelva a insertar el mismo equipo.
        return redirect(url_for('index'))
    
    # Si la petición fue GET (al entrar desde el enlace del menú), renderiza el formulario vacío.
    return render_template('nuevo.html')


if __name__ == '__main__':
    app.run(debug=True)