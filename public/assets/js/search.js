// Live Search Implementation
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;
    
    if (!searchInput || !searchResults) {
        console.error('Search elements not found');
        return;
    }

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
            <a href="${product.url}" class="search-result-item product">
                <img src="${product.image}" alt="${product.name}" class="search-result-image">
                <div class="search-result-info">
                    <div class="search-result-name">${product.name}</div>
                    <div class="search-result-details">${product.details ? product.details.substring(0, 60) + (product.details.length > 60 ? '...' : '') : ''}</div>
                    <div class="search-result-price">₹${product.price}</div>
                </div>
            </a>
        `;
    }

    // Function to create category item HTML
    function createCategoryItem(category) {
        return `
            <a href="${category.url}" class="search-result-item category">
                <div class="search-result-info">
                    <div class="search-result-name">${category.name}</div>
                    <div class="search-result-details">Category</div>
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
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            if (!response.ok) {
                const text = await response.text();
                console.error('Server Response:', text);
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Invalid Content-Type:', contentType);
                console.error('Response Text:', text);
                throw new Error('Invalid response type from server');
            }
            return response.json();
        })
        .then(data => {
            console.log('Search response:', data); // Debug log
            if (data.status === 'success') {
                // data.results is an array of mixed types
                const html = data.results.map(item => {
                    if (item.type === 'product') return createProductCard(item);
                    if (item.type === 'category') return createCategoryItem(item);
                    return '';
                }).join('');
                searchResults.innerHTML = html;
                searchResults.classList.add('active');
            } else if (data.status === 'no_results') {
                showNoResults();
            } else if (data.status === 'error') {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Search error:', error);
            searchResults.innerHTML = `<div class="no-results">An error occurred: ${error.message}</div>`;
            searchResults.classList.add('active');
        });
    }

    // Event listener for input changes (with debouncing)
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = this.value.trim();
        
        // Show/hide results container based on input
        if (searchTerm.length >= 2) {
            searchResults.classList.add('active');
        } else {
            searchResults.classList.remove('active');
        }
        
        searchTimeout = setTimeout(() => {
            performSearch(searchTerm);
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