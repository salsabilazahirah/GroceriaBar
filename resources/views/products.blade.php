<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Groceria</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.12);
            border-color: #fed7aa;
        }
        
        .card-hover.selected {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(249, 115, 22, 0.3);
            border-color: #f97316;
        }
        
        /* Search highlight */
        .search-highlight {
            background-color: #fef3c7;
            padding: 0.125rem 0.25rem;
            border-radius: 0.25rem;
        }
        
        .hidden-product {
            display: none !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100 min-h-screen">
    
    <!-- Header -->
    <header class="container mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="/" class="p-2 hover:bg-white rounded-lg transition">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">groceria.</span>
                </div>
            </div>
            
            <div class="hidden md:flex items-center bg-white/70 backdrop-blur-sm rounded-full px-6 py-3 flex-1 max-w-md mx-8">
                <input type="text" id="searchInput" placeholder="Search for groceries, vegetables, spices..." class="bg-transparent outline-none flex-1 text-gray-600 placeholder-gray-400">
                <button class="ml-2" id="searchButton">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
            
            <div class="relative">
                <button class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center text-white font-semibold shadow-lg hover:shadow-xl transition">
                    <span>U</span>
                </button>
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-white"></div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-12">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">All Products</h1>
            <p class="text-gray-600 text-lg">Discover fresh and finest groceries delivered quickly and conveniently</p>
        </div>

        <!-- Filter Section -->
        <div class="mb-8 flex flex-wrap gap-3 justify-center">
            <button class="px-6 py-2 bg-orange-500 text-white rounded-full font-medium shadow hover:shadow-md transition">All</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow hover:shadow-md hover:bg-orange-50 transition">Vegetables</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow hover:shadow-md hover:bg-orange-50 transition">Fruits</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow hover:shadow-md hover:bg-orange-50 transition">Organic</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow hover:shadow-md hover:bg-orange-50 transition">Dairy</button>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            
            <!-- Product Card 1 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    50% OFF
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh! Carrot</h3>
                    <p class="text-gray-400 text-sm">Orange Tomato, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$2.9</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 2 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    30% OFF
                </div>
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh! Capsicum</h3>
                    <p class="text-gray-400 text-sm">Red Tomato, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$1.9</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 3 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    25% OFF
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Mustard Greens</h3>
                    <p class="text-gray-400 text-sm">Green leaves, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$1.9</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 4 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    15% OFF
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Radish</h3>
                    <p class="text-gray-400 text-sm">Purple Radish, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$2.5</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 5 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    40% OFF
                </div>
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh Corn</h3>
                    <p class="text-gray-400 text-sm">Sweet corn, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$3.2</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 6 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    20% OFF
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh Cucumber</h3>
                    <p class="text-gray-400 text-sm">Green cucumber, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$1.5</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 7 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    35% OFF
                </div>
                <div class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh Beet</h3>
                    <p class="text-gray-400 text-sm">Red beet, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$2.8</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 8 -->
            <div class="bg-white rounded-3xl p-6 shadow-lg card-hover cursor-pointer relative">
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    10% OFF
                </div>
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-2xl p-8 mb-4 flex items-center justify-center" style="height: 200px;">
                    <svg class="w-24 h-24 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">Fresh Eggplant</h3>
                    <p class="text-gray-400 text-sm">Purple eggplant, 1 kg</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-orange-500 font-bold text-xl">$2.1</span>
                        <button class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Pagination -->
        <div class="flex justify-center gap-2 mb-12">
            <button class="px-4 py-2 bg-white rounded-lg shadow hover:bg-orange-50 transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button class="px-4 py-2 bg-orange-500 text-white rounded-lg shadow font-semibold">1</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-lg shadow hover:bg-orange-50 transition">2</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-lg shadow hover:bg-orange-50 transition">3</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-lg shadow hover:bg-orange-50 transition">4</button>
            <button class="px-4 py-2 bg-white rounded-lg shadow hover:bg-orange-50 transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

    </main>

    <!-- Footer -->
    <footer class="container mx-auto px-6 py-8">
        <div class="text-center text-gray-600">
            <p class="text-sm">© 2025 Groceria. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Add interactivity
        const productCards = document.querySelectorAll('.card-hover');
        
        productCards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.closest('button.bg-gray-100')) {
                    return;
                }
                this.classList.toggle('selected');
            });
        });

        document.querySelectorAll('button.bg-gray-100').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const productCard = this.closest('.card-hover');
                const productName = productCard.querySelector('h3').textContent;
                alert(`${productName} added to cart!`);
            });
        });
        
        // Search Functionality
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        
        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let foundCount = 0;
            
            productCards.forEach(card => {
                const productName = card.querySelector('h3').textContent.toLowerCase();
                const productDesc = card.querySelector('p').textContent.toLowerCase();
                const searchContent = productName + ' ' + productDesc;
                
                if (searchTerm === '') {
                    card.classList.remove('hidden-product');
                } else if (searchContent.includes(searchTerm)) {
                    card.classList.remove('hidden-product');
                    foundCount++;
                    
                    // Highlight search term
                    const nameElement = card.querySelector('h3');
                    const originalName = nameElement.textContent;
                    const regex = new RegExp(`(${searchTerm})`, 'gi');
                    nameElement.innerHTML = originalName.replace(regex, '<span class="search-highlight">$1</span>');
                } else {
                    card.classList.add('hidden-product');
                }
            });
            
            // Show no results message
            const existingMessage = document.getElementById('noResultsMessage');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            if (foundCount === 0 && searchTerm !== '') {
                const message = document.createElement('div');
                message.id = 'noResultsMessage';
                message.className = 'col-span-full text-center py-12 text-gray-500';
                message.innerHTML = `
                    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xl font-semibold mb-2">No products found for "${searchTerm}"</p>
                    <p class="text-sm">Try searching with different keywords or browse all products</p>
                `;
                document.querySelector('.grid').appendChild(message);
            }
        }
        
        function clearSearchHighlight() {
            productCards.forEach(card => {
                const nameElement = card.querySelector('h3');
                nameElement.innerHTML = nameElement.textContent;
            });
        }
        
        searchButton.addEventListener('click', performSearch);
        
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        searchInput.addEventListener('input', () => {
            clearSearchHighlight();
            performSearch();
        });
        
        searchInput.addEventListener('focus', () => {
            if (searchInput.value === '') {
                clearSearchHighlight();
                productCards.forEach(card => {
                    card.classList.remove('hidden-product');
                });
                const existingMessage = document.getElementById('noResultsMessage');
                if (existingMessage) {
                    existingMessage.remove();
                }
            }
        });
    </script>

</body>
</html>
