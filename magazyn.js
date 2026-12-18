let emptyStorage = '';
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

async function getProducts() {
    try {
        const response = await fetch('./uslugi/magazyn.php', {
            method: 'POST',
            headers: {
                'X-CSRF-Token': csrfToken
            }
        });
        if (!response.ok) {
            throw new Error(`Błąd HTTP: ${response.status}`);
        }

        const data = await response.json();
        if (data.length == 0) {
            emptyStorage = "Magazyn jest pusty";
        }
        return data;

    } catch (error) {
        console.error('Wystąpił błąd podczas pobierania danych:', error);
    }
}


async function viewProducts() {
    const products = await getProducts();

    if (emptyStorage) {
        const info = document.getElementById("info");
        info.textContent = emptyStorage;
    } else {
        //lista lewa
        const ul = document.getElementById("ul");
        
        products.forEach(element => {
            const li = document.createElement("li");
            li.textContent = `Produkt: ${element.nazwa} | Ilość: ${element.ilosc}`;
            ul.appendChild(li);
        });
    }

}

viewProducts();



async function getProductsList() {
    try {
        const response = await fetch('./uslugi/lista.php', {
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

let productsList = {};
const selectCt = document.getElementById('kategoria');
const selectPr = document.getElementById('produkt');


async function formCategories() {
    productsList = await getProductsList();
    let categories = [];




    productsList.forEach(element => {
        const ifIncludes = categories.includes(element.kategoria);
        if (!ifIncludes) {
            categories.push(element.kategoria);
            const option = document.createElement("option");
            option.value = element.kategoria;
            option.textContent = element.kategoria;
            selectCt.appendChild(option);
        }
    });


    
    console.log(categories);
    return productsList;
}

formCategories();



 selectCt.addEventListener('change', (event) => {
    const firstOption = selectCt.firstElementChild;
    if (firstOption.textContent = "Wybierz kategorię") {
        firstOption.remove();
    }
    const ifselect = event.target.value;
    const value = event.target.options[event.target.selectedIndex].text; 

    if(ifselect) {
        selectPr.innerHTML = '';
        productsList
        .filter(item => item.kategoria === value)
        .forEach(item => {
            const option = document.createElement("option");
            option.value = item.id;
            option.textContent = item.nazwa;
            selectPr.appendChild(option);
        });

    }

 });






