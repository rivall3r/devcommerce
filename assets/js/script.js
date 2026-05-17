// TEMA
const themeToggle = document.getElementById('themeToggle');
const body = document.body;

if(localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark');
    themeToggle.textContent = '☀️';
}

themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark');
    if(body.classList.contains('dark')) {
        localStorage.setItem('theme', 'dark');
        themeToggle.textContent = '☀️';
    } else {
        localStorage.setItem('theme', 'light');
        themeToggle.textContent = '🌙';
    }
});

// MODAL LOGIN
const loginBtn = document.getElementById('loginBtn');
const loginModal = document.getElementById('loginModal');
const closeModal = document.getElementById('closeModal');

if(loginBtn){
    loginBtn.addEventListener('click', () => {
        loginModal.style.display = 'flex';
    });
}

if(closeModal){
    closeModal.addEventListener('click', () => {
        loginModal.style.display = 'none';
    });
}

window.addEventListener('click', (e) => {
    if(e.target === loginModal) {
        loginModal.style.display = 'none';
    }
});

// CARRINHO
let cart = 0;
let cartItems = [];

const cartCount = document.getElementById('cartCount');
const cartIcon = document.querySelector('.cart');
const cartModal = document.getElementById('cartModal');
const closeCart = document.getElementById('closeCart');
const cartItemsDiv = document.getElementById('cartItems');
const emptyCart = document.getElementById('emptyCart');
const cartTotalSpan = document.getElementById('cartTotal');

function updateCartUI(){
    cartItemsDiv.querySelectorAll('.cart-item').forEach(i => i.remove());
    let total = 0;
    cartItems.forEach(item => {
        total += item.preco * item.qty;
        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
            <span>${item.nome} x${item.qty}</span>
            <span>R$ ${(item.preco * item.qty).toFixed(2).replace('.', ',')}</span>
        `;
        cartItemsDiv.appendChild(div);
    });
    emptyCart.style.display = cartItems.length === 0 ? 'block' : 'none';
    cartTotalSpan.textContent = total.toFixed(2).replace('.', ',');
    cartCount.textContent = cart;
    localStorage.setItem('cartItems', JSON.stringify(cartItems));
    localStorage.setItem('cartTotal', total.toFixed(2).replace('.', ','));
}

const addButtons = document.querySelectorAll('.add-cart');

addButtons.forEach(button => {
    button.addEventListener('click', (e) => {
        e.stopPropagation();
        const card = button.closest('.product-card');
        const nome = card.querySelector('h3').textContent;
        const precoText = card.querySelector('p').textContent;
        const preco = parseFloat(precoText.replace('R$','').replace('.','').replace(',','.').trim());
        const existing = cartItems.find(i => i.nome === nome);
        if(existing){
            existing.qty++;
        } else {
            cartItems.push({ nome, preco, qty: 1 });
        }
        cart++;
        updateCartUI();
        button.textContent = 'Adicionado ✓';
        setTimeout(() => { button.textContent = 'Adicionar'; }, 1200);
    });
});

cartIcon.addEventListener('click', () => {
    cartModal.style.display = 'flex';
});

closeCart.addEventListener('click', () => {
    cartModal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if(e.target === cartModal){
        cartModal.style.display = 'none';
    }
});

// MODAL PRODUTO
const productModal = document.getElementById('productModal');
const closeProduct = document.getElementById('closeProduct');

function abrirModalProduto(card){
    const nome = card.querySelector('h3').textContent;
    const preco = card.querySelector('p').textContent;
    const img = card.querySelector('img');

    document.getElementById('modalTitle').textContent = nome;
    document.getElementById('modalPrice').textContent = preco;
    document.getElementById('modalImg').src = img ? img.src : '';

    productModal.style.display = 'flex';
}

if(productModal){

    const addCartModal = document.getElementById('addCartModal');

    addCartModal.addEventListener('click', () => {
        const nome = document.getElementById('modalTitle').textContent;
        const precoText = document.getElementById('modalPrice').textContent;
        const preco = parseFloat(precoText.replace('R$','').replace('.','').replace(',','.').trim());
        const existing = cartItems.find(i => i.nome === nome);
        if(existing){
            existing.qty++;
        } else {
            cartItems.push({ nome, preco, qty: 1 });
        }
        cart++;
        updateCartUI();
        productModal.style.display = 'none';
    });

    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', (e) => {
            if(e.target.classList.contains('add-cart')) return;
            abrirModalProduto(card);
        });
    });

    closeProduct.addEventListener('click', () => {
        productModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if(e.target === productModal){
            productModal.style.display = 'none';
        }
    });

}

// BUSCA COM SUGESTÕES
const searchInput = document.getElementById('searchInput');
const products = document.querySelectorAll('.product-card');

const suggestions = document.createElement('div');
suggestions.className = 'search-suggestions';
document.querySelector('.search-box').appendChild(suggestions);

searchInput.addEventListener('keyup', () => {
    const value = searchInput.value.toLowerCase().trim();

    products.forEach(product => {
        const name = product.dataset.name.toLowerCase();
        product.style.display = name.includes(value) ? 'block' : 'none';
    });

    suggestions.innerHTML = '';

    if(value.length < 2){
        suggestions.style.display = 'none';
        return;
    }

    const matches = [...products].filter(p =>
        p.dataset.name.toLowerCase().includes(value)
    ).slice(0, 2);

    if(matches.length === 0){
        suggestions.style.display = 'none';
        return;
    }

    matches.forEach(card => {
        const nome = card.querySelector('h3').textContent;
        const preco = card.querySelector('p').textContent;
        const img = card.querySelector('img');

        const item = document.createElement('div');
        item.className = 'suggestion-item';
        item.innerHTML = `
            <img src="${img ? img.src : ''}" alt="${nome}">
            <span>${nome}</span>
            <span style="margin-left:auto; opacity:0.6; font-size:13px">${preco}</span>
        `;

        item.addEventListener('click', () => {
            suggestions.style.display = 'none';
            searchInput.value = '';
            abrirModalProduto(card);
        });

        suggestions.appendChild(item);
    });

    suggestions.style.display = 'flex';
});

document.addEventListener('click', (e) => {
    if(!document.querySelector('.search-box').contains(e.target)){
        suggestions.style.display = 'none';
    }
});

// TABS LOGIN/CADASTRO
const showLogin = document.getElementById('showLogin');
const showRegister = document.getElementById('showRegister');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');

if(showLogin){
    showLogin.onclick = () => {
        loginForm.style.display = 'flex';
        registerForm.style.display = 'none';
        showLogin.classList.add('active');
        showRegister.classList.remove('active');
    };
}

if(showRegister){
    showRegister.onclick = () => {
        loginForm.style.display = 'none';
        registerForm.style.display = 'flex';
        showRegister.classList.add('active');
        showLogin.classList.remove('active');
    };
}

