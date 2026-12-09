import pymysql
from flask import Flask, render_template, request

app = Flask(__name__)

DB_CONFIG = {
    'host': 'localhost',
    'port': 41064,
    'user': 'miuu',
    'password': '1234_@DAW2007',
    'database': 'flaskcontacts',
}

def get_connection():
    return pymysql.connect(**DB_CONFIG)

@app.route('/')
def Index():
    conn = get_connection()
    try:
        with conn.cursor() as cur:
            cur.execute('SELECT * FROM contacts')
            data = cur.fetchall()
        print(data)
        return render_template('index.html', contacts=data)
    finally:
        conn.close()

@app.route('/add_contact', methods=['POST'])
def add_contact():
    if request.method == 'POST':
        fullname = request.form['fullname']
        phone = request.form['phone']
        email = request.form['email']
        conn = get_connection()
        try:
            with conn.cursor() as cur:
                cur.execute(
                    'INSERT INTO contacts(fullname, phone, email) VALUES(%s, %s, %s)',
                    (fullname, phone, email),
                )
            conn.commit()
        finally:
            conn.close()
        return 'recibido'