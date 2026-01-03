// Live Search Implementation
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    // Function to show loading state
    function showLoading() {
        searchResults.innerHTML = '<div class="search-loading">Searching...</div>';
        searchResults.classList.add('active');
    }

    // Function to show no results
    function showNoResults() {
        searchResults.innerHTML = '<div class="no-results">No products found</div>';
    }

    // Function to create product card HTML
    function createProductCard(product) {
        return `
            <a href="${product.url}" class="search-result-item">
                <img src="${product.image}" alt="${product.name}" class="search-result-image">
                <div class="search-result-info">
                    <div class="search-result-name">${product.name}</div>
                    <div class="search-result-price">$${product.price}</div>
                </div>
            </a>
        `;
    }

    // Function to perform search
    function performSearch(searchTerm) {
        if (searchTerm.length < 2) {
            searchResults.classList.remove('active');
            return;
        }

        showLoading();

        const formData = new FormData();
        formData.append('search', searchTerm);

        fetch('/mp3/ajax/search_products.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const productsHtml = data.products.map(createProductCard).join('');
                searchResults.innerHTML = productsHtml;
            } else if (data.status === 'no_results') {
                showNoResults();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            searchResults.innerHTML = '<div class="no-results">An error occurred</div>';
        });
    }

    // Event listener for input changes (with debouncing)
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(this.value.trim());
        }, 300);
    });

    // Close search results when clicking outside
    document.addEventListener('click', function(event) {
        if (!searchResults.contains(event.target) && event.target !== searchInput) {
            searchResults.classList.remove('active');
        }
    });

    // Show results again when focusing on input
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            searchResults.classList.add('active');
        }
    });

    // Prevent clicks within search results from closing the dropdown
    searchResults.addEventListener('click', function(event) {
        event.stopPropagation();
    });
});