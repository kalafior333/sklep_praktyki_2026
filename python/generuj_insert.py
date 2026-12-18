from db import database_connect

def gen_produktów():
    conn, cursor = database_connect()

    cursor.execute("SELECT id, nazwa FROM kategorie ORDER BY id ASC")
    kategorie = cursor.fetchall()
    print("Kategorie w bazie: ")
    if kategorie:
        for id , nazwa in kategorie:
            print(f"    {id}: {nazwa}")
    else:
        print(" (brak kategorii w tabeli)")
    with open("kwerendy.sql","w",encoding="utf-8") as plik:
        while True:
            kat_id = None
            if kategorie:
                print("\nDostępne kategorie:")
                for id,nazwa in kategorie:
                    print(f"    {id}: {nazwa}")
                while kat_id is None:
                    wybor = input(
                        "Wybierz kategorie (podaj ID lub nazwę, albo 'stop'):"
                    ).strip()
                    if wybor.lower() == "stop":
                        kat_id = "STOP"
                        break
                    if wybor.isdigit():
                        nr = int(wybor)
                        for id, _ in kategorie:
                            if id ==nr:
                                kat_id = id
                                break
                    if kat_id is None:
                        for id , nazwa in kategorie:
                            if nazwa.lower() == wybor.lower():
                                kat_id = id
                                break
                    if kat_id is None:
                        print("Nie ma takiej kategorii w bazie,spróbuj ponownie.")
            
                if kat_id =="STOP":
                    break
            produkt=input("Podaj nazwę produktu (lub 'stop' aby zakończyć):").strip()
            if produkt.lower() == "stop":
                    break        
                    

            cena = input("Podaj cenę produktu: ")
            nazwa_en = input("Podaj nazwę produktu po angielsku: ")
            opis = input("Podaj opis produktu: ")
            opis_en = input("Podaj opis produktu po angielsku: ")
            zdj = input("Podaj ścieżke do zdjęcia: ")
            plik.write(f"INSERT INTO produkty (kategoria_id,nazwa,nazwa_en,opis,opis_en,cena,zdj) VALUES ({kat_id},'{produkt}','{nazwa_en}','{opis}','{opis_en}',{cena},'{zdj}'\n);")
            cursor.close()
            conn.close()
        print("\nWygenerowano plik kwerendy.sql")
                                                            