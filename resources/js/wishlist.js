function toggleWishlist(serviceId) {
    const button = event.target.closest('button');
    
    fetch(`/wishlist/toggle/${serviceId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the button state using Alpine.js
            const article = button.closest('article');
            if (article && article._x_dataStack && article._x_dataStack[0]) {
                article._x_dataStack[0].isWishlisted = data.is_wishlisted;
            }
        }
    })
    .catch(error => {
        console.error('Error toggling wishlist:', error);
    });
}
