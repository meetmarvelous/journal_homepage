<?php
require_once 'config/db.php';

// Fetch all disciplines
$disciplines = [];
try {
    $stmt = $pdo->query("SELECT * FROM disciplines ORDER BY name");
    $disciplines = $stmt->fetchAll();
} catch (PDOException $e) {
    $disciplines = [];
}

// Fetch journals grouped by discipline
$journals_by_discipline = [];
$total_journals = 0;
try {
    $sql = "SELECT j.*, d.name as discipline_name, d.slug as discipline_slug 
            FROM journals j 
            JOIN disciplines d ON j.discipline_id = d.id 
            ORDER BY d.name, j.title";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch()) {
        $journals_by_discipline[$row['discipline_name']][] = $row;
        $total_journals++;
    }
} catch (PDOException $e) {
    $journals_by_discipline = [];
}

// Fetch site settings
$settings = [];
try {
    $stmt = $pdo->query("SELECT * FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    $settings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journals Directory — <?php echo htmlspecialchars($settings['site_title'] ?? 'InformedLens'); ?></title>
    <meta name="description" content="Browse our comprehensive directory of peer-reviewed academic journals across multiple disciplines.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#F06837',
                        secondary: '#1f2937',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Table Styles */
        .journal-table { border-collapse: separate; border-spacing: 0; }
        .journal-table thead th {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            font-size: 0.7rem;
            padding: 10px 16px;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .journal-table thead th:first-child { border-radius: 12px 0 0 0; }
        .journal-table thead th:last-child  { border-radius: 0 12px 0 0; }

        .journal-table tbody tr.category-row td {
            background: linear-gradient(90deg, #fff7ed 0%, #ffedd5 100%);
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #9a3412;
            padding: 8px 16px;
            border-bottom: 2px solid #fed7aa;
            border-top: 2px solid #fed7aa;
        }
        .journal-table tbody tr.journal-row td {
            padding: 8px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s ease;
            vertical-align: middle;
        }
        .journal-table tbody tr.journal-row:hover td {
            background-color: #fff7ed;
        }
        .journal-table tbody tr.journal-row:nth-child(even):not(:hover) td {
            background-color: #f8fafc;
        }
        .journal-table tbody tr.journal-row:nth-child(odd):not(:hover) td {
            background-color: #ffffff;
        }

        .journal-link {
            color: #1e40af;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .journal-link:hover {
            color: #F06837;
            text-decoration: underline;
        }

        /* Search Highlight */
        .search-highlight {
            background-color: #fef08a;
            padding: 1px 2px;
            border-radius: 2px;
        }

        /* Filter pills */
        .filter-pill {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        .filter-pill:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(240, 104, 55, 0.2);
        }
        .filter-pill.active {
            background-color: #F06837;
            color: #fff;
            border-color: #F06837;
            box-shadow: 0 4px 14px rgba(240, 104, 55, 0.35);
        }

        /* Fade-in animation */
        .fade-in-row {
            animation: fadeInUp 0.35s ease forwards;
            opacity: 0;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Stats card glow */
        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,247,237,0.9) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(240, 104, 55, 0.1);
        }
        .stat-card:hover {
            border-color: rgba(240, 104, 55, 0.3);
            box-shadow: 0 8px 30px rgba(240, 104, 55, 0.1);
        }

        /* Scrollbar for table container */
        .table-container::-webkit-scrollbar { height: 6px; }
        .table-container::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 3px; }
        .table-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .table-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* No results illustration */
        .no-results-icon {
            animation: gentle-bounce 2s ease-in-out infinite;
        }
        @keyframes gentle-bounce {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-6px); }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

<!-- Navigation -->
<header class="glass-nav fixed w-full top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex-shrink-0 flex items-center">
                <a href="index.php" class="flex items-center gap-3">
                    <img class="h-10 w-auto" src="assets/images/logo.png" alt="InformedLens Logo">
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">InformedLens</span>
                </a>
            </div>
            <nav class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-gray-600 hover:text-primary font-medium transition-colors">Home</a>
                <a href="journals.php" class="text-primary font-semibold border-b-2 border-primary pb-1 transition-colors">Journals</a>
                <a href="#" class="text-gray-600 hover:text-primary font-medium transition-colors">About</a>
                <a href="#" class="text-gray-600 hover:text-primary font-medium transition-colors">Resources</a>
                <a href="#" class="bg-primary text-white px-5 py-2.5 rounded-full font-medium hover:bg-orange-600 transition-all shadow-lg shadow-orange-200 transform hover:-translate-y-0.5">
                    Submit Paper
                </a>
            </nav>
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="index.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Home</a>
            <a href="journals.php" class="block px-3 py-2 rounded-md text-base font-medium text-primary hover:bg-gray-50 font-bold">Journals</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">About</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Resources</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-primary hover:bg-gray-50 font-bold">Submit Paper</a>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
<div class="h-20"></div>

<main class="flex-grow">

<!-- Page Hero -->
<section class="relative bg-gradient-to-br from-slate-900 via-gray-900 to-slate-800 overflow-hidden">
    <!-- Decorative elements -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-white/5 rounded-full"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] border border-white/5 rounded-full"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/10 rounded-full px-4 py-1.5 mb-6">
                <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                <span class="text-sm text-gray-300 font-medium">Open Access Publishing</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4">
                Journals <span class="text-primary">Directory</span>
            </h1>
            <p class="text-lg text-gray-400 leading-relaxed max-w-2xl mx-auto">
                Browse our comprehensive collection of peer-reviewed academic journals, organized by discipline. 
                Each journal upholds the highest standards of scholarly research.
            </p>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-12 max-w-3xl mx-auto">
            <div class="stat-card rounded-xl p-4 text-center transition-all duration-300">
                <div class="text-2xl font-bold text-primary"><?php echo $total_journals; ?></div>
                <div class="text-xs text-gray-500 font-medium mt-1">Journals</div>
            </div>
            <div class="stat-card rounded-xl p-4 text-center transition-all duration-300">
                <div class="text-2xl font-bold text-primary"><?php echo count($disciplines); ?></div>
                <div class="text-xs text-gray-500 font-medium mt-1">Disciplines</div>
            </div>
            <div class="stat-card rounded-xl p-4 text-center transition-all duration-300">
                <div class="text-2xl font-bold text-primary">100%</div>
                <div class="text-xs text-gray-500 font-medium mt-1">Open Access</div>
            </div>
            <div class="stat-card rounded-xl p-4 text-center transition-all duration-300">
                <div class="text-2xl font-bold text-primary">Peer</div>
                <div class="text-xs text-gray-500 font-medium mt-1">Reviewed</div>
            </div>
        </div>
    </div>
</section>

<!-- Journals Table Section -->
<section id="journals" class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Controls Bar -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Search -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="journalSearch" placeholder="Search journals..." 
                           class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all bg-gray-50 focus:bg-white"
                           autocomplete="off">
                    <button id="clearSearch" class="hidden absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Result count -->
                <div class="flex items-center gap-3">
                    <span id="resultCount" class="text-sm text-gray-500">
                        Showing <strong class="text-gray-700"><?php echo $total_journals; ?></strong> journals
                    </span>
                </div>
            </div>

            <!-- Discipline Filter Pills -->
            <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-100">
                <button class="filter-pill active text-xs font-semibold px-4 py-2 rounded-full border border-gray-200 bg-white text-gray-600" data-filter="all">
                    All Disciplines
                </button>
                <?php foreach ($disciplines as $d): ?>
                    <button class="filter-pill text-xs font-semibold px-4 py-2 rounded-full border border-gray-200 bg-white text-gray-600" 
                            data-filter="<?php echo htmlspecialchars($d['name']); ?>">
                        <?php echo htmlspecialchars($d['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="table-container overflow-x-auto">
                <table class="journal-table w-full" id="journalsTable">
                    <thead>
                        <tr>
                            <th class="text-left" style="width: 5%">#</th>
                            <th class="text-left" style="width: 55%">Journal Title</th>
                            <th class="text-left" style="width: 30%">Description</th>
                            <th class="text-center" style="width: 10%">Details</th>
                        </tr>
                    </thead>
                    <tbody id="journalsBody">
                        <?php if (empty($journals_by_discipline)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-16 text-gray-400">
                                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <p class="text-lg font-medium">No journals found</p>
                                    <p class="text-sm mt-1">Check back later for updates.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $counter = 0; ?>
                            <?php foreach ($journals_by_discipline as $discipline => $journals): ?>
                                <!-- Category Header Row -->
                                <tr class="category-row" data-discipline="<?php echo htmlspecialchars($discipline); ?>">
                                    <td colspan="4">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-4 h-4 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                            </svg>
                                            <span><?php echo htmlspecialchars($discipline); ?></span>
                                            <span class="text-xs font-medium bg-orange-200/60 text-orange-800 rounded-full px-2.5 py-0.5">
                                                <?php echo count($journals); ?>
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                                <?php foreach ($journals as $journal): ?>
                                    <?php $counter++; ?>
                                    <tr class="journal-row fade-in-row" 
                                        data-discipline="<?php echo htmlspecialchars($discipline); ?>"
                                        data-title="<?php echo htmlspecialchars(strtolower($journal['title'])); ?>"
                                        data-desc="<?php echo htmlspecialchars(strtolower($journal['description'] ?? '')); ?>"
                                        style="animation-delay: <?php echo ($counter * 30); ?>ms">
                                        <td class="text-gray-400 text-sm font-mono"><?php echo $counter; ?></td>
                                        <td>
                                            <a href="<?php echo htmlspecialchars($journal['detail_link']); ?>" 
                                               class="journal-link text-sm md:text-base" 
                                               title="<?php echo htmlspecialchars($journal['title']); ?>">
                                                <?php echo htmlspecialchars($journal['title']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <p class="text-gray-500 text-xs md:text-sm line-clamp-2 leading-relaxed">
                                                <?php echo htmlspecialchars($journal['description'] ?? '—'); ?>
                                            </p>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo htmlspecialchars($journal['detail_link']); ?>" 
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-50 text-primary hover:bg-primary hover:text-white transition-all duration-200"
                                               title="View details">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- No Results State (hidden by default) -->
            <div id="noResults" class="hidden py-16 text-center">
                <div class="no-results-icon">
                    <svg class="w-20 h-20 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <p class="text-lg font-semibold text-gray-400 mt-4">No journals match your search</p>
                <p class="text-sm text-gray-400 mt-1">Try adjusting your search terms or filter.</p>
                <button onclick="clearAllFilters()" class="mt-4 text-primary font-medium text-sm hover:underline">Clear all filters</button>
            </div>
        </div>

    </div>
</section>

<script>
    // Auto-scroll to table on page load
    window.addEventListener('DOMContentLoaded', function() {
        if (!window.location.hash) {
            document.getElementById('journals').scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>

<!-- CTA Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-8 md:p-14 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-56 h-56 rounded-full bg-primary opacity-10"></div>
            <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-56 h-56 rounded-full bg-blue-500 opacity-10"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">Ready to publish your research?</h3>
                    <p class="text-gray-400 text-base">Submit your manuscript to any of our peer-reviewed journals today.</p>
                </div>
                <a href="#" class="flex-shrink-0 inline-flex items-center gap-2 bg-primary text-white px-8 py-4 rounded-full font-semibold hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/20 transform hover:-translate-y-1">
                    Submit a Paper
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

</main>

<?php include 'includes/footer.php'; ?>

<script>
(function() {
    const searchInput  = document.getElementById('journalSearch');
    const clearBtn     = document.getElementById('clearSearch');
    const resultCount  = document.getElementById('resultCount');
    const noResults    = document.getElementById('noResults');
    const tableBody    = document.getElementById('journalsBody');
    const filterPills  = document.querySelectorAll('.filter-pill');
    const allRows      = tableBody.querySelectorAll('tr');
    const journalRows  = tableBody.querySelectorAll('tr.journal-row');
    const categoryRows = tableBody.querySelectorAll('tr.category-row');
    
    let activeFilter = 'all';

    // Discipline filter
    filterPills.forEach(pill => {
        pill.addEventListener('click', function() {
            filterPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            applyFilters();
        });
    });

    // Search
    searchInput.addEventListener('input', function() {
        clearBtn.classList.toggle('hidden', this.value.length === 0);
        applyFilters();
    });

    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        clearBtn.classList.add('hidden');
        applyFilters();
    });

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;
        const visibleDisciplines = new Set();

        journalRows.forEach(row => {
            const discipline = row.dataset.discipline;
            const title = row.dataset.title;
            const desc  = row.dataset.desc;

            const matchFilter = (activeFilter === 'all' || discipline === activeFilter);
            const matchSearch = (!query || title.includes(query) || desc.includes(query));

            if (matchFilter && matchSearch) {
                row.style.display = '';
                visibleCount++;
                visibleDisciplines.add(discipline);
            } else {
                row.style.display = 'none';
            }
        });

        // Show/hide category rows
        categoryRows.forEach(row => {
            const discipline = row.dataset.discipline;
            const matchFilter = (activeFilter === 'all' || discipline === activeFilter);
            row.style.display = (matchFilter && visibleDisciplines.has(discipline)) ? '' : 'none';
        });

        // Update count & no-results
        resultCount.innerHTML = `Showing <strong class="text-gray-700">${visibleCount}</strong> journal${visibleCount !== 1 ? 's' : ''}`;
        
        const table = document.getElementById('journalsTable');
        if (visibleCount === 0) {
            table.style.display = 'none';
            noResults.classList.remove('hidden');
        } else {
            table.style.display = '';
            noResults.classList.add('hidden');
        }
    }

    // Global clear
    window.clearAllFilters = function() {
        searchInput.value = '';
        clearBtn.classList.add('hidden');
        filterPills.forEach(p => p.classList.remove('active'));
        filterPills[0].classList.add('active');
        activeFilter = 'all';
        applyFilters();
    };
})();
</script>

</body>
</html>
