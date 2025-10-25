document.addEventListener('DOMContentLoaded', function () {
    const cartCountSpan = document.querySelector('.sidebar .cart-count');
    const addToCartButtons = document.querySelectorAll('.add-to-cart');

    function getCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    function saveCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    function updateCartCount() {
        const cart = getCart();
        let count = 0;
        for (const item of cart) {
            count += item.qty;
        }
        if (cartCountSpan) {
            cartCountSpan.textContent = `Cart (${count})`;
        }
    }

    // Update displayed per-product quantities from cart (keeps UI in sync across pages)
    function updateProductQtyDisplays() {
        const cart = getCart();
        document.querySelectorAll('.product-qty').forEach(span => {
            const id = span.getAttribute('data-id');
            const item = cart.find(i => i.id === id);
            span.textContent = item ? item.qty : 0;
        });
    }

    addToCartButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const price = parseFloat(button.getAttribute('data-price'));

            // Read the quantity shown in the UI for this product
            const qtySpan = document.querySelector('.product-qty[data-id="' + id + '"]');
            let qty = qtySpan ? parseInt(qtySpan.textContent || '0', 10) : 0;
            qty = isNaN(qty) ? 0 : qty;
            if (qty <= 0) {
                alert('Please select a quantity before adding to cart.');
                return;
            }

            let cart = getCart();
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.qty += qty;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    desc: '',
                    price: price,
                    qty: qty
                });
            }

            saveCart(cart);
            updateCartCount();
            alert(`${name} ADDED TO CART.`);
        });
    });

    updateCartCount();
    updateProductQtyDisplays();
    // +/- buttons: update displayed quantity only
    document.querySelectorAll('.btn-increase-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const span = document.querySelector('.product-qty[data-id="' + id + '"]');
            if (!span) return;
            let qty = parseInt(span.textContent || '0', 10);
            qty = isNaN(qty) ? 0 : qty;
            qty++;
            span.textContent = qty;
        });
    });

    document.querySelectorAll('.btn-decrease-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const span = document.querySelector('.product-qty[data-id="' + id + '"]');
            if (!span) return;
            let qty = parseInt(span.textContent || '0', 10);
            qty = isNaN(qty) ? 0 : qty;
            if (qty > 0) qty--;
            span.textContent = qty;
        });
    });
});