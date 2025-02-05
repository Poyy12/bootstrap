// Tambahkan ke keranjang
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', () => {
        const productElement = button.closest('.product');
        const productId = productElement.dataset.id;

        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&quantity=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Produk berhasil ditambahkan ke keranjang!');
            }
        });
    });
});

// Ambil isi keranjang
function loadCart() {
    fetch('cart.php')
        .then(response => response.json())
        .then(data => {
            const cartItemsContainer = document.getElementById('cart-items');
            cartItemsContainer.innerHTML = '';
            data.forEach(item => {
                const listItem = document.createElement('li');
                listItem.textContent = `${item.name} - Rp${item.price.toLocaleString()} x${item.quantity}`;
                cartItemsContainer.appendChild(listItem);
            });
        });
}

// Panggil loadCart saat keranjang dibuka
document.getElementById('cart-button').addEventListener('click', () => {
    loadCart();
    document.getElementById('cart-modal').style.display = 'block';
});
