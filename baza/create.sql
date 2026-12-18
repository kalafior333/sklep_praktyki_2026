CREATE DATABASE sklep;
USE sklep;


CREATE TABLE uzytkownicy (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE,
    haslo VARCHAR(255),
    kod VARCHAR(10),
    data_pocz TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE kategorie (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nazwa VARCHAR(20) UNIQUE,
    nazwa_en VARCHAR(20),
    sciezka VARCHAR(255)
);


CREATE TABLE produkty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_kategorii INT,
    nazwa VARCHAR(20),
    nazwa_en VARCHAR(20),
    opis VARCHAR(20),
    opis_en VARCHAR(20),
    cena DECIMAL(10,2),
    zdj VARCHAR(50),
    FOREIGN KEY (id_kategorii) REFERENCES kategorie(id)
);



CREATE TABLE magazyn (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produktu INT,
    ilosc INT,
    FOREIGN KEY (id_produktu) REFERENCES produkty(id)
);

CREATE TABLE pracownicy (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login_pracownika VARCHAR(20) UNIQUE,
    haslo VARCHAR(255)
);



CREATE TABLE zamowienia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    temp_user VARCHAR(255),
    data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pozycja (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_zamowienia INT,
    id_produktu INT,
    ilosc INT,
    FOREIGN KEY (id_zamowienia) REFERENCES zamowienia(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produktu) REFERENCES produkty(id)
);


CREATE TABLE kupony(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nazwa VARCHAR(255),
    id_produktu INT,
    przecena VARCHAR(200),
    FOREIGN KEY(id_produktu) REFERENCES produkty(id)

);


CREATE TABLE klientkupon(
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_kuponu INT,
    id_uzytkownika INT,
    czy_użyty BOOLEAN,
    id_produktu INT,
    FOREIGN KEY(id_kuponu) REFERENCES kupony(id),
    FOREIGN KEY(id_uzytkownika) REFERENCES uzytkownicy(id)
);

