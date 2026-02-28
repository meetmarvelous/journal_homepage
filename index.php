<?php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch Site Settings
$settings = [];
try {
    $stmt = $pdo->query("SELECT * FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    // Fallback defaults if DB fails
    $settings['welcome_message'] = 'Welcome to InformedLens';
    $settings['welcome_subtext'] = 'Explore our academic journals.';
}

// Fetch Journals Grouped by Discipline
$journals_by_discipline = [];
try {
    $sql = "SELECT j.*, d.name as discipline_name, d.slug as discipline_slug 
            FROM journals j 
            JOIN disciplines d ON j.discipline_id = d.id 
            ORDER BY d.id, j.title";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch()) {
        $journals_by_discipline[$row['discipline_name']][] = $row;
    }
} catch (PDOException $e) {
    echo "<div class='text-red-500 p-4'>Error loading journals: " . $e->getMessage() . "</div>";
}
?>

<!-- Hero Section -->
<section class="relative bg-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-50 to-white opacity-90"></div>
        <!-- Abstract background pattern could go here -->
        <svg class="absolute right-0 top-0 h-full w-1/2 text-orange-50 transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <polygon points="50,0 100,0 50,100 0,100" />
        </svg>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6">
                <?php echo htmlspecialchars($settings['welcome_message']); ?>
            </h1>
            <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                <?php echo htmlspecialchars($settings['welcome_subtext']); ?>
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#journals" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-primary hover:bg-orange-600 md:text-lg transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Explore our Journals
                </a>
                <a href="#" class="inline-flex items-center justify-center px-8 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 md:text-lg transition-all shadow-sm hover:shadow-md">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Key Actions Section -->
<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="#" class="group p-6 rounded-2xl bg-orange-50 hover:bg-orange-100 transition-colors border border-orange-100">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-white text-primary flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Submit a Paper</h3>
                        <p class="text-sm text-gray-600">Start your submission process</p>
                    </div>
                </div>
            </a>
            <a href="#" class="group p-6 rounded-2xl bg-blue-50 hover:bg-blue-100 transition-colors border border-blue-100">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-white text-blue-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Track a Paper</h3>
                        <p class="text-sm text-gray-600">Check status of your manuscript</p>
                    </div>
                </div>
            </a>
            <a href="#journals" class="group p-6 rounded-2xl bg-green-50 hover:bg-green-100 transition-colors border border-green-100">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-white text-green-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Explore Journals</h3>
                        <p class="text-sm text-gray-600">Browse by discipline</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Journals Section -->
<section id="journals" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Our Journals</h2>
            <p class="mt-4 text-lg text-gray-600">Browse our collection of peer-reviewed journals by discipline.</p>
        </div>

        <?php if (empty($journals_by_discipline)): ?>
            <div class="text-center text-gray-500 py-10">No journals found. Please check back later.</div>
        <?php else: ?>
            <?php foreach ($journals_by_discipline as $discipline => $journals): ?>
                <div class="mb-16">
                    <div class="flex items-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 border-l-4 border-primary pl-4">
                            <?php echo htmlspecialchars($discipline); ?>
                        </h3>
                        <div class="ml-4 flex-grow h-px bg-gray-200"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <?php foreach ($journals as $journal): ?>
                            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col h-full group">
                                <div class="relative aspect-square overflow-hidden bg-gray-100">
                                    <img src="<?php echo htmlspecialchars($journal['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($journal['title']); ?>" 
                                         class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                                <div class="p-6 flex-grow flex flex-col">
                                    <h4 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors">
                                        <?php echo htmlspecialchars($journal['title']); ?>
                                    </h4>
                                    <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">
                                        <?php echo htmlspecialchars($journal['description']); ?>
                                    </p>
                                    <a href="<?php echo htmlspecialchars($journal['detail_link']); ?>" 
                                       class="inline-flex items-center text-primary font-semibold hover:text-orange-700 transition-colors mt-auto">
                                        View Journal
                                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Resources/Support Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-3xl p-8 md:p-16 relative overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-primary opacity-10"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-blue-500 opacity-10"></div>

            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold text-white mb-6">Resources for the Academic Community</h2>
                <p class="text-gray-400 mb-10 text-lg">
                    Whether you are an author, reviewer, or reader, we have the tools and guidelines you need to succeed.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="bg-gray-800 p-6 rounded-xl hover:bg-gray-750 transition-colors">
                        <h4 class="text-white font-bold mb-2 flex items-center">
                            <svg class="w-5 h-5 text-primary mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            For Authors
                        </h4>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li><a href="#" class="hover:text-primary">Submission Guidelines</a></li>
                            <li><a href="#" class="hover:text-primary">Manuscript Formatting</a></li>
                            <li><a href="#" class="hover:text-primary">Copyright Information</a></li>
                        </ul>
                    </div>
                    
                    <div class="bg-gray-800 p-6 rounded-xl hover:bg-gray-750 transition-colors">
                        <h4 class="text-white font-bold mb-2 flex items-center">
                            <svg class="w-5 h-5 text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            For Reviewers
                        </h4>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li><a href="#" class="hover:text-primary">Peer Review Process</a></li>
                            <li><a href="#" class="hover:text-primary">Reviewer Guidelines</a></li>
                            <li><a href="#" class="hover:text-primary">Become a Reviewer</a></li>
                        </ul>
                    </div>

                    <div class="bg-gray-800 p-6 rounded-xl hover:bg-gray-750 transition-colors">
                        <h4 class="text-white font-bold mb-2 flex items-center">
                            <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            Open Access
                        </h4>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li><a href="#" class="hover:text-primary">Policy Overview</a></li>
                            <li><a href="#" class="hover:text-primary">Article Processing Charges</a></li>
                            <li><a href="#" class="hover:text-primary">License Details</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
