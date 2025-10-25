// Add-to-cart UI behavior belongs in page-specific scripts (`index.js`, `product.js`).

(function () {
    function getCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    function saveCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
    }

    function updateCartCount() {
        const cartCountSpan = document.querySelector('.sidebar .cart-count');
        const cart = getCart();
        let count = 0;
        for (const item of cart) count += item.qty;
        if (cartCountSpan) cartCountSpan.textContent = `Cart (${count})`;
    }

    // Expose helpers to other scripts
    window.cartHelpers = {
        getCart,
        saveCart,
        updateCartCount
    };

    // Update visible count on load
    document.addEventListener('DOMContentLoaded', updateCartCount);
})();
// ...original cart.js code here if different...
