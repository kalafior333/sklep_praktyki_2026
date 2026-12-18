import bcrypt
def pracownicy():
    with open("kwerendy.sql","w",encoding="utf-8") as plik:
        while True:
                        

            imie = input("Podaj imie pracownika: (lub stop)")
            if imie == "stop":
                break
            nazwisko = input("Podaj nazwisko pracownika: ")
            login = f"{imie}_{nazwisko}"
            print(f"Login pracownika to {login}")
            haslo = input("Podaj hasło dla pracownika: ")
            haslo_hash = bcrypt.hashpw(
                haslo.encode("utf-8"),
                bcrypt.gensalt()
            ).decode("utf-8")
            login_sql = login.replace("'", "''")
            haslo_hash_sql = haslo_hash.replace("'", "''")
            plik.write(f"INSERT INTO pracownicy (login_pracownika,haslo) VALUES ('{login_sql}','{haslo_hash_sql}'\n);")
            plik.flush()
        print("\nEdytowano plik kwerendy.sql")
