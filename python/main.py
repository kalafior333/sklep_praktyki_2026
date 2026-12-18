from generuj_insert import gen_produktów
from generuj_kategorie import gen_kategorie
from generuj_kupony import gen_kupony
from usun_kupon import us_kupony
from pracownicy import pracownicy

print("Witaj w programie konfigurującym sklep")
print("1- stwórz produkt")
print("2- stwórz kategorię")
print("3- stwórz kupon")
print("4- usuń kupon")
print("5- dodaj pracownika")


wybor = input("Wybierz zadanie: ")
if wybor == "1":
    gen_produktów()
if wybor == "2":
    gen_kategorie()
if wybor == "3":
    gen_kupony()
if wybor == "4":
    us_kupony()  
if wybor == "5":
    pracownicy()
    