<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Journal Repository</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        .journal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .active-category {
            background-color: #3b82f6;
            color: white;
        }
        .pdf-preview {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-book-open text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800">Universtias Bhakti Pertiwi Indonesia Repository</h1>
                </div>
                <div class="relative w-full md:w-auto">
                    <input type="text" placeholder="Search journals..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button class="absolute right-3 top-2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-1/4 bg-white p-6 rounded-lg shadow-sm">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4">Upload New Journal</h2>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-50 transition">
                        <i class="fas fa-cloud-upload-alt text-3xl text-blue-500 mb-2"></i>
                        <p class="text-sm text-gray-600">Click to upload PDF or drag & drop</p>
                        <input type="file" class="hidden" accept=".pdf">
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4">Journal Categories</h2>
                    <div class="space-y-2">
                        <button class="w-full text-left px-3 py-2 rounded active-category">All Journals</button>
                        <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-100">Science & Technology</button>
                        <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-100">Social Sciences</button>
                        <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-100">Medical Research</button>
                        <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-100">Engineering</button>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4">Publication Year</h2>
                    <div class="flex flex-col">
                        <label class="inline-flex items-center mt-1">
                            <input type="checkbox" class="form-checkbox text-blue-500" checked>
                            <span class="ml-2">Last 5 years</span>
                        </label>
                        <label class="inline-flex items-center mt-1">
                            <input type="checkbox" class="form-checkbox text-blue-500">
                            <span class="ml-2">2015-2020</span>
                        </label>
                        <label class="inline-flex items-center mt-1">
                            <input type="checkbox" class="form-checkbox text-blue-500">
                            <span class="ml-2">Before 2015</span>
                        </label>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-semibold mb-4">Sort By</h2>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Newest First</option>
                        <option>Oldest First</option>
                        <option>Most Viewed</option>
                        <option>Alphabetical</option>
                    </select>
                </div>
            </aside>

            <!-- Journal List -->
            <div class="w-full lg:w-3/4">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold">Showing 47 journals</h2>
                    <div class="flex gap-2">
                        <button class="p-2 rounded-full hover:bg-gray-100">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="p-2 rounded-full bg-gray-100">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Journal Card 1 -->
                    <div class="journal-card bg-white rounded-lg overflow-hidden shadow-sm transition duration-300">
                        <div class="pdf-preview h-40 flex items-center justify-center">
                            <img src="https://placehold.co/300x200" alt="PDF document cover with scientific charts and diagrams showing research data visualization" class="w-full h-full object-cover" />
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-medium px-2 py-1 bg-blue-100 text-blue-800 rounded">Science</span>
                                <span class="text-xs text-gray-500">2023</span>
                            </div>
                            <h3 class="font-bold text-lg mb-2">Exploring Quantum Computing Algorithms</h3>
                            <p class="text-sm text-gray-600 mb-3">Research on quantum supremacy and novel algorithms for optimization problems.</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500"><i class="fas fa-eye mr-1"></i> 1,245</span>
                                <span class="text-gray-500"><i class="fas fa-download mr-1"></i> 458</span>
                                <button class="text-blue-600 hover:text-blue-800 font-medium">Read More</button>
                            </div>
                        </div>
                    </div>

                    <!-- Journal Card 2 -->
                    <div class="journal-card bg-white rounded-lg overflow-hidden shadow-sm transition duration-300">
                        <div class="pdf-preview h-40 flex items-center justify-center">
                            <img src="https://placehold.co/300x200" alt="Medical research journal cover with microscopic cell imagery and DNA strand visualization" class="w-full h-full object-cover" />
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-medium px-2 py-1 bg-green-100 text-green-800 rounded">Medical</span>
                                <span class="text-xs text-gray-500">2022</span>
                            </div>
                            <h3 class="font-bold text-lg mb-2">Advances in CRISPR Technology</h3>
                            <p class="text-sm text-gray-600 mb-3">Recent developments and ethical considerations in gene editing techniques.</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500"><i class="fas fa-eye mr-1"></i> 2,876</span>
                                <span class="text-gray-500"><i class="fas fa-download mr-1"></i> 921</span>
                                <button class="text-blue-600 hover:text-blue-800 font-medium">Read More</button>
                            </div>
                        </div>
                    </div>

                    <!-- Journal Card 3 -->
                    <div class="journal-card bg-white rounded-lg overflow-hidden shadow-sm transition duration-300">
                        <div class="pdf-preview h-40 flex items-center justify-center">
                            <img src="https://placehold.co/300x200" alt="Social sciences journal cover showing diverse group of people collaborating in work environment" class="w-full h-full object-cover" />
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-medium px-2 py-1 bg-purple-100 text-purple-800 rounded">Social</span>
                                <span class="text-xs text-gray-500">2023</span>
                            </div>
                            <h3 class="font-bold text-lg mb-2">The Impact of Remote Work on Productivity</h3>
                            <p class="text-sm text-gray-600 mb-3">A comprehensive study of knowledge worker performance in distributed teams.</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500"><i class="fas fa-eye mr-1"></i> 3,412</span>
                                <span class="text-gray-500"><i class="fas fa-download mr-1"></i> 1,203</span>
                                <button class="text-blue-600 hover:text-blue-800 font-medium">Read More</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-8">
                    <nav class="inline-flex rounded-md shadow">
                        <a href="#" class="px-3 py-2 rounded-l-md border border-gray-300 bg-gray-100 text-gray-700">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-white text-blue-600">1</a>
                        <a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-white hover:bg-gray-50">2</a>
                        <a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-white hover:bg-gray-50">3</a>
                        <a href="#" class="px-3 py-2 rounded-r-md border border-gray-300 bg-white hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </main>

    <!-- Journal Modal (Hidden by default) -->
    <div id="journalModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-xl font-bold">Journal Details</h3>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <h4 class="text-2xl font-bold mb-2">Exploring Quantum Computing Algorithms</h4>
                        <div class="flex items-center mb-4">
                            <span class="text-sm font-medium px-2 py-1 bg-blue-100 text-blue-800 rounded mr-3">Science</span>
                            <span class="text-sm text-gray-500">Published: June 15, 2023</span>
                        </div>
                        <p class="text-gray-700 mb-6">
                            This research paper investigates the potential of quantum computing algorithms to solve optimization problems more efficiently than classical computers. We present three novel quantum algorithms tested on IBM's quantum processors and analyze their performance against classical counterparts.
                        </p>
                        <div class="mb-6">
                            <h5 class="font-bold mb-2">Authors</h5>
                            <p>Dr. Amelia Rodriguez (MIT), Prof. James Chen (Stanford), Dr. Sarah Johnson (Google Quantum AI)</p>
                        </div>
                        <div class="mb-6">
                            <h5 class="font-bold mb-2">Keywords</h5>
                            <div class="flex flex-wrap gap-2">
                                <span class="text-xs px-2 py-1 bg-gray-100 rounded">Quantum Computing</span>
                                <span class="text-xs px-2 py-1 bg-gray-100 rounded">Optimization</span>
                                <span class="text-xs px-2 py-1 bg-gray-100 rounded">Algorithms</span>
                                <span class="text-xs px-2 py-1 bg-gray-100 rounded">Quantum Supremacy</span>
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-1">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="mb-4">
                                <img src="https://placehold.co/300x400" alt="Detailed preview of quantum computing journal showing circuit diagrams and performance graphs" class="w-full rounded" />
                            </div>
                            <div class="flex justify-between mb-4">
                                <div>
                                    <span class="block text-gray-500 text-sm">Views</span>
                                    <span class="font-semibold">1,245</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-sm">Downloads</span>
                                    <span class="font-semibold">458</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-sm">Pages</span>
                                    <span class="font-semibold">32</span>
                                </div>
                            </div>
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded mb-2">
                                <i class="fas fa-download mr-2"></i> Download PDF
                            </button>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 px-4 rounded">
                                <i class="far fa-bookmark mr-2"></i> Add to Collection
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t bg-gray-50">
                <h5 class="font-bold mb-2">Related Journals</h5>
                <div class="flex overflow-x-auto gap-4 py-2">
                    <img src="https://placehold.co/150x200" alt="Quantum error correction research journal cover" class="h-32 rounded cursor-pointer hover:shadow-md transition" />
                    <img src="https://placehold.co/150x200" alt="Quantum hardware advances journal cover" class="h-32 rounded cursor-pointer hover:shadow-md transition" />
                    <img src="https://placehold.co/150x200" alt="Post-quantum cryptography journal cover" class="h-32 rounded cursor-pointer hover:shadow-md transition" />
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample journal data
        const journals = [
            {
                id: 1,
                title: "Exploring Quantum Computing Algorithms",
                category: "Science",
                year: "2023",
                description: "Research on quantum supremacy and novel algorithms for optimization problems.",
                views: 1245,
                downloads: 458,
                image: "https://placehold.co/300x200"
            },
            {
                id: 2,
                title: "Advances in CRISPR Technology",
                category: "Medical",
                year: "2022",
                description: "Recent developments and ethical considerations in gene editing techniques.",
                views: 2876,
                downloads: 921,
                image: "https://placehold.co/300x200"
            },
            {
                id: 3,
                title: "The Impact of Remote Work on Productivity",
                category: "Social",
                year: "2023",
                description: "A comprehensive study of knowledge worker performance in distributed teams.",
                views: 3412,
                downloads: 1203,
                image: "https://placehold.co/300x200"
            }
        ];

        // DOM Elements
        const journalCards = document.querySelectorAll('.journal-card');
        const journalModal = document.getElementById('journalModal');
        const closeModal = document.getElementById('closeModal');

        // Show journal details modal
        journalCards.forEach(card => {
            card.addEventListener('click', function() {
                journalModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close modal
        closeModal.addEventListener('click', function() {
            journalModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        });

        // Close modal when clicking outside
        journalModal.addEventListener('click', function(e) {
            if (e.target === journalModal) {
                journalModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });

        // Simulate file upload functionality
        const uploadArea = document.querySelector('.border-dashed');
        const fileInput = document.querySelector('input[type="file"]');

        uploadArea.addEventListener('click', function() {
            fileInput.click();
        });

        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                alert(`File "${e.target.files[0].name}" uploaded successfully!`);
            }
        });

        // Category filter buttons
        const categoryButtons = document.querySelectorAll('aside button:not(.active-category)');
        categoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.querySelector('.active-category').classList.remove('active-category');
                this.classList.add('active-category');
                // In a real app, you would filter journals here
            });
        });
    </script>
</body>
</html>