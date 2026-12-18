from db import database_connect

def gen_kategorie():
    conn, cursor = database_connect()





    with open("kwerendy.sql","w",encoding="utf-8") as plik:
        while True:
            nazwa = input("Podaj kategorie: (lub stop)").strip()
            if nazwa.lower() == "stop":
                        break
            else:
                nazwa_en = input("Podaj kategorie po angielsku: ")
                sciezka = input("Podaj ścieżke do obrazka: ")
                plik.write(f"INSERT INTO kategorie (nazwa,nazwa_en,sciezka) VALUES ('{nazwa}','{nazwa_en}','{sciezka}'\n);")
    cursor.close()
    conn.close()
    print("\nWygenerowano plik kwerendy.sql")
                                                        