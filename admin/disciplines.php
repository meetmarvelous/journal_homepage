<?php
require_once 'includes/auth_check.php';
require_once '../config/db.php';
include 'includes/header.php';

$message = '';

    // Handle Delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'];
            try {
                $stmt = $pdo->prepare("DELETE FROM disciplines WHERE id = ?");
                $stmt->execute([$id]);
                $message = "Discipline deleted.";
            } catch (PDOException $e) {
                $message = "Error: " . $e->getMessage();
            }
        }
    }

    // Fetch Disciplines
    $disciplines = $pdo->query("SELECT * FROM disciplines ORDER BY name")->fetchAll();
    ?>

    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Disciplines</h1>
                <p class="mt-1 text-sm text-gray-500">Manage journal categories.</p>
            </div>
            <a href="discipline_form.php" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Add New Discipline
            </a>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                <?php foreach ($disciplines as $discipline): ?>
                    <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($discipline['name']); ?></h4>
                            <p class="text-sm text-gray-500">Slug: <?php echo htmlspecialchars($discipline['slug']); ?></p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <a href="discipline_form.php?id=<?php echo $discipline['id']; ?>" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                            <form method="POST" action="" onsubmit="return confirm('Are you sure? This will delete all journals in this category (or set them to null).');" class="inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $discipline['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
</div>

<?php include 'includes/footer.php'; ?>
