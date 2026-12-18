from db import database_connect

def gen_kupony():
    conn, cursor = database_connect()

    cursor.execute("SELECT id, nazwa FROM produkty ORDER BY id ASC")
    produkty = cursor.fetchall()
    print("Produkty w bazie: ")
    if produkty:
        for id , nazwa in produkty:
            print(f"    {id}: {nazwa}")
    else:
        print(" (brak produktu w tabeli)")
    with open("kwerendy.sql","w",encoding="utf-8") as plik:
        while True:
            pro_id = None
            if produkty:
                print("\nDostępne produkty:")
                for id,nazwa in produkty:
                    print(f"    {id}: {nazwa}")
                while pro_id is None:
                    wybor = input(
                        "Wybierz produkt (podaj ID lub nazwę, albo 'stop'):"
                    ).strip()
                    if wybor.lower() == "stop":
                        pro_id = "STOP"
                        break
                    if wybor.isdigit():
                        nr = int(wybor)
                        for id, _ in produkty:
                            if id ==nr:
                                pro_id = id
                                break
                    if pro_id is None:
                        for id , nazwa in produkty:
                            if nazwa.lower() == wybor.lower():
                                pro_id = id
                                break
                    if pro_id is None:
                        print("Nie ma takiej kategorii w bazie,spróbuj ponownie.")
            
                if pro_id =="STOP":
                    break
            kupon=input("Podaj nazwę kuponu (lub 'stop' aby zakończyć):").strip()
            if kupon.lower() == "stop":
                    break        
                    

            przecena = input("Podaj przecene produktu: ")
            plik.write(f"INSERT INTO kupony (nazwa,id_produktu,przecena) VALUES ('{kupon}',{pro_id},{przecena}\n);")
            cursor.close()
            conn.close()
        print("\nWygenerowano plik kwerendy.sql")