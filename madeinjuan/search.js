// Search functionality for both index.php and product.php
document.addEventListener('DOMContentLoaded', function() {
    const searchBar = document.querySelector('input[placeholder="Search products..."]');
    if (!searchBar) return;

    searchBar.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const productCards = document.querySelectorAll('.flip-card');

        productCards.forEach(card => {
            // Get product name from front card
            const productName = card.querySelector('.flip-card-front h3').textContent.toLowerCase();
            
            // Get product description from back card
            const productDescription = card.querySelector('.flip-card-back p')?.textContent.toLowerCase() || '';
            
            // Get product price
            const productPrice = card.querySelector('.flip-card-front .text-maroon-700')?.textContent.toLowerCase() || '';

            // Check if the search term appears in any of the product details
            if (productName.includes(searchTerm) || 
                productDescription.includes(searchTerm) || 
                productPrice.includes(searchTerm)) {
                card.style.display = '';  // Show the card
                card.style.animation = 'fadeIn 0.5s';
            } else {
                card.style.display = 'none';  // Hide the card
            }
        });
    });
});