document.addEventListener("DOMContentLoaded", function () {

    let cart = JSON.parse(sessionStorage.getItem("cart")) || [];
    let cartSpan = document.getElementById("cart-count");

    function getCount() {
        return cart.reduce(function(sum, item) { return sum + item.qty; }, 0);
    }

    function saveCart() {
        sessionStorage.setItem("cart", JSON.stringify(cart));
        sessionStorage.setItem("cartCount", getCount());
    }

    if (cartSpan) {
        cartSpan.innerHTML = '<img src="shoppingcart.png"> ' + getCount();
        cartSpan.style.cursor = "pointer";
        cartSpan.onclick = function() {
            window.location.href = "cart.html";
        };
    }

    let productButtons = document.querySelectorAll(".product-card button");
    for (let i = 0; i < productButtons.length; i++) {
        productButtons[i].onclick = function () {
            let card = this.closest(".product-card");
            let name = card.querySelector("h2").textContent;
            let price = card.querySelector("p").textContent;
            let img = card.querySelector("img").getAttribute("src");
            let selectEl = card.querySelector("select");
            let size = selectEl ? selectEl.value : null;

            // check if already in cart (same name + size)
            let found = false;
            for (let j = 0; j < cart.length; j++) {
                if (cart[j].name === name && cart[j].size === size) {
                    cart[j].qty++;
                    found = true;
                    break;
                }
            }
            if (!found) {
                cart.push({ name: name, price: price, img: img, size: size, qty: 1 });
            }

            saveCart();
            if (cartSpan) {
                cartSpan.innerHTML = '<img src="shoppingcart.png"> ' + getCount();
            }
            alert("Produit ajouté !");
        };
    }

    let search = document.getElementById("search-input");
    let items = document.querySelectorAll(".product-card");

    if (search) {
        search.onkeyup = function () {
            let input = search.value.toLowerCase();
            for (let i = 0; i < items.length; i++) {
                let title = items[i].querySelector("h2").textContent.toLowerCase();
                if (title.indexOf(input) > -1) {
                    items[i].style.display = "block";
                } else {
                    items[i].style.display = "none";
                }
            }
        };
    }

    let form = document.getElementById("signup-form");
    let statusBox = document.getElementById("signup-errors");

    if (form) {
        form.onsubmit = function (e) {
            e.preventDefault();

            let firstName = document.getElementById("prenom").value;
            let lastName = document.getElementById("nom").value;
            let emailAddr = document.getElementById("signup-email").value;
            let pwd = document.getElementById("password").value;
            let years = document.getElementById("age").value;

            let sex = document.getElementById("gender") ? document.getElementById("gender").value : "male";

            let request = new XMLHttpRequest();
            let query = "signup.php?prenom=" + firstName + "&nom=" + lastName + "&email=" + emailAddr + "&password=" + pwd + "&age=" + years + "&gender=" + sex;

            request.open("GET", query, true);

            request.onreadystatechange = function () {
                if (request.readyState === 4 && request.status === 200) {
                    statusBox.innerHTML = request.responseText;
                }
            };

            request.send();
        };
    }
});
