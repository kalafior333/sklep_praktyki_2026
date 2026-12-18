from db import database_connect

def us_kupony():
    import os

    conn, cursor = database_connect()

    cursor.execute("""
        SELECT id, nazwa
        FROM kupony
        ORDER BY id ASC
    """)

    kupony = cursor.fetchall()

    print("Kupony w bazie:")

    if kupony:
        for id_kuponu, nazwa in kupony:
            print(f"    {id_kuponu}: {nazwa}")
    else:
        print("    Brak kuponów w tabeli.")

    nazwa_pliku = os.path.abspath("kwerendy.sql")

    print(f"\nPlik zostanie zapisany tutaj:")
    print(nazwa_pliku)

    liczba_zapisow = 0

    with open(nazwa_pliku, "w", encoding="utf-8") as plik:
        while True:
            nazwak = input(
                "\nPodaj nazwę kuponu lub wpisz 'stop': "
            ).strip()

            if nazwak.lower() == "stop":
                break

            znaleziony_kupon = next(
                (
                    (id_kuponu, nazwa)
                    for id_kuponu, nazwa in kupony
                    if nazwa.strip().lower() == nazwak.lower()
                ),
                None
            )

            if znaleziony_kupon is None:
                print("Nie ma takiego kuponu.")
                continue

            id_kuponu, prawidlowa_nazwa = znaleziony_kupon

            polecenie_1 = (
                f"DELETE FROM klientkupon "
                f"WHERE id_kuponu = {id_kuponu};\n"
            )

            polecenie_2 = (
                f"DELETE FROM kupony "
                f"WHERE id = {id_kuponu};\n"
            )

            plik.write(polecenie_1)
            plik.write(polecenie_2)

            
            plik.flush()

            liczba_zapisow += 1

            print(
                f"Zapisano polecenia dla kuponu "
                f"'{prawidlowa_nazwa}' o id {id_kuponu}."
            )

    cursor.close()
    conn.close()

    print(f"\nLiczba zapisanych kuponów: {liczba_zapisow}")
    print(f"Plik to kwerendy.sql")