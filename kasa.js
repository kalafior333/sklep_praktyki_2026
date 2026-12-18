//funkcja init
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
async function init() {
    renderCategories();

}
//funckja pobranie kategorii
async function getCategories() {
    try {
        const response = await fetch('./uslugi/kategorie.php', {
            method: 'POST', 
            headers: {
                'X-CSRF-Token': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error(`Błąd HTTP: ${response.status}`);
        }

        const data = await response.json();
        return data;

    } catch (error) {
        console.error('Wystąpił błąd podczas pobierania danych:', error);
    }
}

//funkcja pobrania produtków
async function getProducts(id) {
    //odczyt json 
    try {
        const response = await fetch('./uslugi/produkty.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            // parametry
            body: JSON.stringify({
                id: id
            })
        });
        const data = await response.json();

        return data;


    } catch (error) {

    console.error('Błąd połączenia z PHP:', error);

    }
}

//funkcja wyświetlania kategorii 
async function renderCategories() {
    //pobranie kategorii 
    const categories = await getCategories();
    //wyświetlenie kategorii 
    if (categories) {
        const categoriesParent = document.getElementById('categories-list');
        categoriesParent.innerHTML = '';
        const button = document.getElementById('return-btn');
        button.classList.add('return-hide');
        //aktualizacja komunikatu
        const info = document.getElementById('info-select');
        info.textContent = "Wybierz kategorię, żeby wprowadzić produkt";
        categories.forEach(element => {
            //div zewnętrzny
            const categoryContainer = document.createElement('div');
            categoryContainer.classList.add('categories-list-position');
            //dodanie listenera z id które przekażemy do php
            categoryContainer.addEventListener('click', () => {
                renderProducts(element.id);
            });
            //div wew
            const div = document.createElement('div');
            //img - svg
            const icon = document.createElement('img');
            icon.src = element.sciezka;
            icon.height = 100;
            icon.width = 100;
            //nazwa - p
            const p = document.createElement('p');
            p.textContent = element.nazwa;
            //wstawianie
            categoriesParent.appendChild(categoryContainer);
            categoryContainer.appendChild(div);
            div.appendChild(icon);
            div.appendChild(p);
        });
    }
}

//funkcja wyświetlania produktów dla danej kategorii 
async function renderProducts(id) {
    const productsList = await getProducts(id);
    if (productsList) {
        //aktualizacja komunikatu
        const info = document.getElementById('info-select');
        info.textContent = "Wybierz produkt, a następnie ilość";
        //pojawienie się przycisku
        const button = document.getElementById('return-btn');
        button.classList.remove('return-hide');
        button.addEventListener('click', () => {
            renderCategories();
        });



        const categoriesParent = document.getElementById('categories-list');
        categoriesParent.textContent = '';
        productsList.forEach(element => {
            //div zewnętrzny
            const categoryContainer = document.createElement('div');
            categoryContainer.classList.add('categories-list-position');
            categoryContainer.classList.add('product-to-handle');
            categoryContainer.dataset.id = element.id;

            categoryContainer.addEventListener('click', (event) => {
                productSelect(event, element.cena, element.nazwa);
            });

            //div wew
            const div = document.createElement('div');
            //img - svg
            const icon = document.createElement('img');
            icon.src = element.sciezka;
            icon.height = 100;
            icon.width = 100;
            //nazwa - p
            const p = document.createElement('p');
            p.textContent = element.nazwa;
            //wstawianie
            categoriesParent.appendChild(categoryContainer);
            categoryContainer.appendChild(div);
            div.appendChild(icon);
            div.appendChild(p);
        });
    }

}

function productSelect(event, cena, nazwa) {
    const productId = event.currentTarget.dataset.id; 
    console.log(productId);
    renderProductAmount(productId, cena, nazwa);

}



function renderProductAmount(productId, cena, nazwa) {
    const div = document.createElement('div');
    div.classList.add("amount-popup-container");
    document.body.appendChild(div);

    const amountPanelBorder = document.createElement('div');
    amountPanelBorder.classList.add('amount-panel-border');
    div.appendChild(amountPanelBorder);

    const screen = document.createElement('div');
    screen.classList.add('popup-screen');
    screen.id = 'screen';
    amountPanelBorder.appendChild(screen);

    const buttonsContainer = document.createElement('div');
    buttonsContainer.classList.add("popup-buttons");
    amountPanelBorder.appendChild(buttonsContainer);

    for(let i=1; i<12; i++) {
        const button = document.createElement('div');
        button.classList.add("number-button");
        const buttonContent = document.createElement('span')
        if (i < 10) {
            buttonContent.textContent = i;
        } else if (i == 10) {
            buttonContent.textContent = '0';
        } else {
            buttonContent.textContent = '➜';
            button.classList.add("next-btn");
            button.dataset.id = 'next';
        }
        button.appendChild(buttonContent);
        buttonsContainer.appendChild(button);

        button.addEventListener('click', (event) => {
                setProductAmount(event, productId, cena, nazwa);
            });
    }


    const returnButton = document.createElement('div');
    returnButton.textContent = 'Cofnij';
    returnButton.classList.add('return-button');
    returnButton.addEventListener('click', () => {
        hideProductAmount();
    });
    div.appendChild(returnButton);
}


function hideProductAmount() {
    const elementToRemove = document.querySelector(".amount-popup-container");
    elementToRemove.remove();
}

async function checkProductAble(howMuch, productId, cena, nazwa) {
    console.log(`How much: ${howMuch}`);
    console.log("product id:"+productId);
    let data = {};
    try {
        const response = await fetch('./uslugi/dostepnosc.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            // parametry
            body: JSON.stringify({
                id: productId,
                howmuch: howMuch
            })
        });
        
        data = await response.json();
        console.log(data);



    } catch (error) {

    console.error('Błąd połączenia z PHP:', error);

    }

    if (!data.stan) {
        alert("Brak produktu w magazynie");
    } else if (data.stan) {
        const newAmount = data.ilosc;
        addProductToBasket(newAmount, cena, nazwa, productId);
    }


}

let basket = [];

function addProductToBasket(ilosc, cena, nazwa, productId) {

    
    
    const parent = document.getElementById('product-list');

    const info = parent.querySelector('.pusty-koszyk');
    if (info) {
        info.remove();
    }
    
    const existingRow = parent.querySelector(`.product-list-position[data-product-id="${productId}"]`);

    
    const content = `
        <div class="product-high-line">
            <p>${nazwa}</p>
            <p>${(cena * ilosc).toFixed(2)} PLN</p>
        </div>
        <div class="product-low-line">
             <p>${ilosc} x ${cena} PLN</p>
        </div>`;
    
    
    if (existingRow) {
        existingRow.innerHTML = content;

    } else {
        const child = document.createElement('div');
        child.classList.add('product-list-position');
        child.innerHTML = content;
        child.dataset.productId = productId;
        parent.appendChild(child);  

    }
    
    const ifExist = basket.find(item => item.id === productId);

    if(ifExist) {
        const price = cena * ilosc;
        ifExist.cena = price;
        ifExist.ilosc = ilosc;
    } else {
        const price = cena * ilosc;
        basket.push({id: productId, nazwa: nazwa, cena: price, ilosc: ilosc});
    }
    
    console.log(basket);


    countSum();
}



function countSum() {
    let sum = 0;
    basket.forEach(element => {
        const price = element.cena;
        sum += price;
    });
    console.log(sum);
    const div = document.getElementById('suma-ostateczna');
    div.innerHTML = `${sum.toFixed(2)} PLN`;


    document.getElementById('product-counter').textContent = basket.length;
}




function setProductAmount(event, productId, cena, nazwa) {
    const check = event.currentTarget.dataset.id;
    const screen = document.getElementById('screen');
    const oldValue = screen.textContent;
    if (check == 'next') {
        const numberOldValue = Number(oldValue);
        console.log("po numberze"+numberOldValue);
        if (numberOldValue > 99 ||  numberOldValue == '' || numberOldValue == 0) {
            alert("Ilość produktów musi się mieścić między 1 a 99");
            screen.textContent = '';
        } else {
            hideProductAmount();
            checkProductAble(numberOldValue, productId, cena, nazwa);
        }
    } else {
        const value = event.currentTarget.textContent.trim();
        console.log(value);
        screen.textContent =  oldValue + value;
    }
}








init();


