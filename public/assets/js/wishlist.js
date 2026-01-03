document.addEventListener('DOMContentLoaded', function() {
    function updateHeaderCount(count) {
        // Ensure there's a span.cart-count element we can reuse or create one for wishlist
        var wishlistLink = document.querySelector('.header-actions a[href$="/wishlist.php"]');
        if (!wishlistLink) return;
        var existing = wishlistLink.querySelector('.wishlist-count');
        if (!existing) {
            existing = document.createElement('span');
            existing.className = 'wishlist-count';
            existing.style.marginLeft = '6px';
            existing.style.background = 'var(--primary)';
            existing.style.color = '#000';
            existing.style.padding = '2px 6px';
            existing.style.borderRadius = '10px';
            existing.style.fontSize = '0.75rem';
            existing.style.fontWeight = '700';
            wishlistLink.appendChild(existing);
        }
        existing.textContent = count > 0 ? count : '';
    }

    document.querySelectorAll('.wishlist-btn[data-product-id]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var pid = this.getAttribute('data-product-id');
            if (!pid) return;
            fetch('/mp3/ajax/toggle_wishlist.php', {
                method: 'POST',
                body: new URLSearchParams({ product_id: pid }),
                headers: { 'Accept': 'application/json' }
            }).then(function(res) {
                return res.json();
            }).then(function(data) {
                if (data.status === 'success') {
                    if (data.action === 'added') {
                        btn.classList.add('in-wishlist');
                        // change icon to solid
                        var i = btn.querySelector('i');
                        if (i) { i.classList.remove('far'); i.classList.add('fas'); }
                    } else {
                        btn.classList.remove('in-wishlist');
                        var i = btn.querySelector('i');
                        if (i) { i.classList.remove('fas'); i.classList.add('far'); }
                    }
                    updateHeaderCount(data.count);
                } else {
                    alert('Error: ' + (data.message || 'Unable to update wishlist'));
                }
            }).catch(function(err) {
                console.error(err);
                alert('Network error');
            });
        });
    });
});
