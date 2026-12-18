INSERT INTO kategorie (nazwa, nazwa_en, sciezka) VALUES
    ('pieczywo', 'bakery','./ikony/pieczywo.svg'),
    ('owoce', 'fruits','./ikony/owoce.svg'),
    ('warzywa', 'vegetables','./ikony/warzywa.svg'),
    ('słodycze', 'sweets','./ikony/slodycze.svg'),
    ('słone przekąski', 'salty snacks','./ikony/slone-przekaski.svg'),
    ('nabiał', 'dairy','./ikony/nabial.svg'),
    ('napoje', 'beverages','./ikony/napoje.svg'),
    ('mięso i ryby', 'meat and fish','./ikony/mieso-ryby.svg'),
    ('alkohol', 'alcohol', './ikony/alkohol.svg');

INSERT INTO produkty (id_kategorii, nazwa, nazwa_en, opis, opis_en, cena, zdj) VALUES 
    -- 1: pieczywo
    (1, 'Chleb wiejski', 'Country bread', 'Chleb na zakwasie', 'Sourdough bread', 4.99, './produkty/1.jpg'),
    (1, 'Bułka kajzerka', 'Kaiser roll', 'Świeża bułka 50g', 'Fresh roll 50g', 0.49, './produkty/2.jpg'),
    (1, 'Bagietka czosnkowa', 'Garlic baguette', 'Chrupiąca z masłem', 'Crispy with butter', 3.50, './produkty/3.jpg'),
    (1, 'Croissant maślany', 'Butter croissant', 'Wypiek francuski', 'French pastry', 2.99, './produkty/4.jpg'),

    -- 2: owoce
    (2, 'Banany luz', 'Loose bananas', 'Słodkie z Ekwadoru', 'Sweet from Ecuador', 6.99, './produkty/5.jpg'),
    (2, 'Jabłka Ligol', 'Ligol apples', 'Polskie soczyste', 'Juicy Polish apples', 3.49, './produkty/6.jpg'),
    (2, 'Pomarańcze deser.', 'Dessert oranges', 'Bez pestek 1kg', 'Seedless 1kg', 5.99, './produkty/7.jpg'),
    (2, 'Borówka amerykańska', 'Blueberries', 'Opakowanie 250g', '250g pack', 8.99, './produkty/8.jpg'),

    -- 3: warzywa
    (3, 'Pomidory malinowe', 'Raspberry tomatoes', 'Słodkie polskie', 'Sweet Polish tomatoes', 11.99, './produkty/9.jpg'),
    (3, 'Ogórek zielony', 'Green cucumber', 'Długi szklarniowy', 'Long greenhouse cucumber', 4.50, './produkty/10.jpg'),
    (3, 'Ziemniaki młode', 'New potatoes', 'Worek 2kg myte', 'Washed 2kg bag', 7.99, './produkty/11.jpg'),
    (3, 'Papryka czerwona', 'Red bell pepper', 'Słodka chrupiąca', 'Sweet and crunchy', 12.99, './produkty/12.jpg'),

    -- 4: słodycze
    (4, 'Czekolada mleczna', 'Milk chocolate', 'Tabliczka 100g', '100g bar', 4.79, './produkty/13.jpg'),
    (4, 'Ciastka kruche', 'Shortbread cookies', 'Z kawałkami czekol.', 'With chocolate chips', 5.49, './produkty/14.jpg'),
    (4, 'Żelki owocowe', 'Fruit gummies', 'Mix smaków 200g', 'Mixed flavors 200g', 4.99, './produkty/15.jpg'),

    -- 5: słone przekąski
    (5, 'Chipsy solone', 'Salted potato chips', 'Ziemniaczane 140g', 'Potato chips 140g', 6.49, './produkty/16.jpg'),
    (5, 'Orzeszki ziemne', 'Peanuts', 'Prażone solone 200g', 'Roasted and salted 200g', 5.99, './produkty/17.jpg'),
    (5, 'Paluszki słone', 'Salty breadsticks', 'Tradycyjne 300g', 'Traditional 300g', 3.89, './produkty/18.jpg'),

    -- 6: nabiał
    (6, 'Mleko świeże 3.2%', 'Fresh milk 3.2%', 'Butelka 1 litr', '1 liter bottle', 3.79, './produkty/19.jpg'),
    (6, 'Masło ekstra 82%', 'Extra butter 82%', 'Kostka 200g', '200g block', 7.49, './produkty/20.jpg'),
    (6, 'Ser Gouda plastry', 'Sliced Gouda cheese', 'Opakowanie 150g', '150g pack', 4.99, './produkty/21.jpg'),
    (6, 'Jogurt naturalny', 'Natural yogurt', 'Gęsty kubek 400g', 'Thick 400g cup', 2.69, './produkty/22.jpg'),

    -- 7: napoje
    (7, 'Woda niegazowana', 'Still water', 'Źródlana 1.5L', 'Spring water 1.5L', 1.89, './produkty/23.jpg'),
    (7, 'Sok pomarańczowy', 'Orange juice', '100% tłoczony 1L', '100% pressed 1L', 5.99, './produkty/24.jpg'),
    (7, 'Napój gazowany Cola', 'Cola carbonated drink', 'Butelka 2L', '2L bottle', 7.99, './produkty/25.jpg'),

    -- 8: mięso i ryby
    (8, 'Pierś z kurczaka', 'Chicken breast', 'Filet świeży 1kg', 'Fresh fillet 1kg', 21.99, './produkty/26.jpg'),
    (8, 'Łosoś wędzony', 'Smoked salmon', 'Plastry 100g', 'Slices 100g', 13.99, './produkty/27.jpg'),
    (8, 'Mięso mielone', 'Minced meat', 'Wieprzowe 500g', 'Pork 500g', 9.99, './produkty/28.jpg'),

    -- 9: alkohol
    (9, 'Piwo jasne pełne', 'Pale lager beer', 'Butelka 500ml', '500ml bottle', 3.99, './produkty/29.jpg'),
    (9, 'Wino czerwone', 'Red wine', 'Wytrawne 750ml', 'Dry 750ml', 24.99, './produkty/30.jpg');


INSERT INTO magazyn (id_produktu,ilosc) VALUES ('1','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('2','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('3','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('4','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('5','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('6','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('7','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('8','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('9','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('10','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('11','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('12','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('13','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('14','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('15','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('16','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('17','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('18','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('19','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('20','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('21','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('22','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('23','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('24','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('25','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('26','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('27','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('28','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('29','123');
INSERT INTO magazyn (id_produktu,ilosc) VALUES ('30','123');




INSERT INTO kupony (id_produktu, przecena) VALUES (7,'10');
INSERT INTO kupony (id_produktu, przecena) VALUES (9,'15');
INSERT INTO kupony (id_produktu, przecena) VALUES (11,'30');
INSERT INTO kupony (id_produktu, przecena) VALUES (20,'40');
INSERT INTO kupony (id_produktu, przecena) VALUES (29,'99');