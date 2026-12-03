from flask import Flask, flash, redirect, render_template, request, url_for
import os
import mysql.connector

app = Flask(__name__)
app.secret_key = "ligaFlaskClase"  # Cambia esto a una clave secreta segura

DB_CONFIG = {
    "host": "localhost",  # o "localhost"
    "port": 41064,
    "user": "miuu",
    "password": "daw2007_2",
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




if __name__ == '__main__':
    app.run(debug=True)