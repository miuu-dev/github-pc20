import pymysql
pymysql.install_as_MySQLdb()
import random

from flask import Flask, request, jsonify
from flask_mysqldb import MySQL

app = Flask(__name__)

# Configuración de la conexión a MySQL (ajusta usuario, contraseña o puerto según tu entorno)
app.config['MYSQL_HOST'] = 'localhost'
app.config['MYSQL_USER'] = 'miuu'
app.config['MYSQL_PASSWORD'] = 'daw2007_'
app.config['MYSQL_DB'] = 'animales'
app.config['MYSQL_CHARSET'] = 'utf8mb4'
app.config['MYSQL_PORT'] = 41064

mysql = MySQL(app)


# 1. LISTAR TODOS LOS PERROS (GET)
@app.route('/api/perros', methods=['GET'])
def listar_perros():
    cur = None
    try:
        cur = mysql.connection.cursor()
        cur.execute('SELECT id, raza, color, peso, edad, sexo, hijos FROM perros')
        datos = cur.fetchall()

        perros = []
        for fila in datos:
            perro = {
                'id': fila[0],
                'raza': fila[1],
                'color': fila[2],
                'peso': fila[3],
                'edad': fila[4],
                'sexo': fila[5],
                'hijos': fila[6]
            }
            perros.append(perro)

        return jsonify({'perros': perros, 'mensaje': 'Listado de perros'}), 200
    except Exception as e:
        return jsonify({'error': 'Error en la conexión a la BD', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()


# 2. VER UN PERRO POR ID (GET)
@app.route('/api/perros/<int:id>', methods=['GET'])
def ver_perro(id):
    cur = None
    try:
        cur = mysql.connection.cursor()
        cur.execute('SELECT id, raza, color, peso, edad, sexo, hijos FROM perros WHERE id = %s', (id,))
        datos = cur.fetchone()

        if datos is not None:
            perro = {
                'id': datos[0],
                'raza': datos[1],
                'color': datos[2],
                'peso': datos[3],
                'edad': datos[4],
                'sexo': datos[5],
                'hijos': datos[6]
            }
            return jsonify(perro), 200
        else:
            return jsonify({'error': 'Perro no encontrado'}), 404
    except Exception as e:
        return jsonify({'error': 'Error en la conexión a la BD', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()


# 3. INSERTAR UN PERRO (POST)
@app.route('/api/perros', methods=['POST'])
def insertar_perro():
    data = request.get_json(silent=True)
    if not data:
        return jsonify({'error': 'El cuerpo de la petición debe ser JSON'}), 400

    raza = data.get('raza')
    color = data.get('color')
    peso = data.get('peso')
    edad = data.get('edad')
    sexo = data.get('sexo')
    hijos = data.get('hijos')

    if not all([raza, color, sexo]):
        return jsonify({'error': 'Faltan campos obligatorios (raza, color, sexo)'}), 400

    cur = None
    try:
        cur = mysql.connection.cursor()
        sql = '''INSERT INTO perros (raza, color, peso, edad, sexo, hijos)
                VALUES (%s, %s, %s, %s, %s, %s)'''
        cur.execute(sql, (raza, color, peso, edad, sexo, hijos))
        mysql.connection.commit()
        return jsonify({'mensaje': 'Perro registrado', 'id': cur.lastrowid}), 201
    except Exception as e:
        mysql.connection.rollback()
        return jsonify({'error': 'Error al registrar el perro', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()


# 4. ACTUALIZAR UN PERRO (PUT)
@app.route('/api/perros/<int:id>', methods=['PUT'])
def actualizar_perro(id):
    data = request.get_json(silent=True)
    if not data:
        return jsonify({'error': 'El cuerpo de la petición debe ser JSON'}), 400

    raza = data.get('raza')
    color = data.get('color')
    peso = data.get('peso')
    edad = data.get('edad')
    sexo = data.get('sexo')
    hijos = data.get('hijos')

    if not all([raza, color, sexo]):
        return jsonify({'error': 'Faltan campos obligatorios (raza, color, sexo)'}), 400

    cur = None
    try:
        cur = mysql.connection.cursor()
        sql = '''UPDATE perros
                SET raza = %s, color = %s, peso = %s, edad = %s, sexo = %s, hijos = %s
                WHERE id = %s'''
        cur.execute(sql, (raza, color, peso, edad, sexo, hijos, id))
        mysql.connection.commit()

        if cur.rowcount == 0:
            return jsonify({'error': 'Perro no encontrado'}), 404

        return jsonify({'mensaje': 'Perro actualizado correctamente'}), 200
    except Exception as e:
        mysql.connection.rollback()
        return jsonify({'error': 'Error al actualizar el perro', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()


# 5. ELIMINAR UN PERRO (DELETE)
@app.route('/api/perros/<int:id>', methods=['DELETE'])
def eliminar_perro(id):
    cur = None
    try:
        cur = mysql.connection.cursor()
        cur.execute('DELETE FROM perros WHERE id = %s', (id,))
        mysql.connection.commit()

        if cur.rowcount == 0:
            return jsonify({'error': 'Perro no encontrado'}), 404

        return jsonify({'mensaje': 'Perro eliminado correctamente'}), 200
    except Exception as e:
        mysql.connection.rollback()
        return jsonify({'error': 'Error al eliminar el perro', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()


# 6. CRUZAR DOS PERROS (POST)
@app.route('/api/perros/cruzar', methods=['POST'])
def cruzar_perros():
    data = request.get_json(silent=True)
    if not data:
        return jsonify({'error': 'El cuerpo de la petición debe ser JSON'}), 400

    id1 = data.get('id1')
    id2 = data.get('id2')

    # Validar que llegan ambos IDs y no son el mismo perro
    if not id1 or not id2:
        return jsonify({'error': 'Debes indicar id1 e id2'}), 400

    if id1 == id2:
        return jsonify({'error': 'No se puede cruzar un perro consigo mismo'}), 400

    cur = None
    try:
        cur = mysql.connection.cursor()

        # 1. Buscar los datos de ambos perros en la BD
        cur.execute('SELECT id, raza, color, peso, edad, sexo, hijos FROM perros WHERE id = %s', (id1,))
        perro1 = cur.fetchone()

        cur.execute('SELECT id, raza, color, peso, edad, sexo, hijos FROM perros WHERE id = %s', (id2,))
        perro2 = cur.fetchone()

        if perro1 is None or perro2 is None:
            return jsonify({'error': 'Uno o ambos perros no existen'}), 404

        # 2. Comprobar que sean de distinto sexo (macho y hembra)
        sexo1 = (perro1[5] or '').strip().lower()
        sexo2 = (perro2[5] or '').strip().lower()

        if {sexo1, sexo2} != {'macho', 'hembra'}:
            return jsonify({'error': 'Para cruzarlos debe haber un macho y una hembra'}), 400

        # 3. Calcular los atributos del cachorro
        raza1, raza2 = perro1[1], perro2[1]
        raza_cachorro = raza1 if raza1.lower() == raza2.lower() else f"Mestizo ({raza1} x {raza2})"

        color1, color2 = perro1[2], perro2[2]
        color_cachorro = color1 if color1.lower() == color2.lower() else f"{color1} y {color2}"

        peso1 = float(perro1[3]) if perro1[3] is not None else 10.0
        peso2 = float(perro2[3]) if perro2[3] is not None else 10.0
        peso_cachorro = round(((peso1 + peso2) / 2) * 0.15, 2)  # 15 % del peso medio adulto al nacer

        edad_cachorro = 0
        sexo_cachorro = random.choice(['macho', 'hembra'])
        hijos_cachorro = 0

        # 4. Insertar el cachorro y sumar +1 hijo a cada progenitor
        sql_insert = '''INSERT INTO perros (raza, color, peso, edad, sexo, hijos)
                    VALUES (%s, %s, %s, %s, %s, %s)'''
        cur.execute(sql_insert, (
            raza_cachorro,
            color_cachorro,
            peso_cachorro,
            edad_cachorro,
            sexo_cachorro,
            hijos_cachorro
        ))
        nuevo_id = cur.lastrowid

        cur.execute('UPDATE perros SET hijos = COALESCE(hijos, 0) + 1 WHERE id IN (%s, %s)', (id1, id2))
        mysql.connection.commit()

        cachorro = {
            'id': nuevo_id,
            'raza': raza_cachorro,
            'color': color_cachorro,
            'peso': peso_cachorro,
            'edad': edad_cachorro,
            'sexo': sexo_cachorro,
            'hijos': hijos_cachorro
        }

        return jsonify({
            'mensaje': 'Cruce realizado con éxito',
            'cachorro': cachorro
        }), 201

    except Exception as e:
        mysql.connection.rollback()
        return jsonify({'error': 'Error al realizar el cruce', 'detalle': str(e)}), 500
    finally:
        if cur:
            cur.close()

if __name__ == '__main__':
    app.run(debug=True)