import mysql.connector

def database_connect():
    host = "localhost"
    user = "root"
    password = ""
    database = "sklep"

    conn = mysql.connector.connect(
        host=host,
        user=user,
        password=password,
        database=database
    )
    cursor = conn.cursor()

    return conn, cursor