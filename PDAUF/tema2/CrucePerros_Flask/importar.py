import sqlite3
from app import app, mysql

# 1. Leer los 10 perros con sus números reales desde el archivo SQLite original
sq_conn = sqlite3.connect("animales.db")
sq_cur = sq_conn.cursor()
sq_cur.execute("SELECT id, raza, color, peso, edad, sexo, hijos FROM perros")
filas = sq_cur.fetchall()
sq_conn.close()

# 2. Volcarlos en MySQL usando tu mysql.connection
with app.app_context():
    cur = mysql.connection.cursor()
    cur.execute("TRUNCATE TABLE perros")
    cur.executemany(
        "INSERT INTO perros (id, raza, color, peso, edad, sexo, hijos) VALUES (%s, %s, %s, %s, %s, %s, %s)",
        filas
    )
    mysql.connection.commit()
    cur.close()

print(f"Importados {len(filas)} perros con sus datos reales.")