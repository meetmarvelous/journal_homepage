<?php
require_once 'includes/auth_check.php';
require_once '../config/db.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
$discipline = null;
$message = '';
$error = '';

// Fetch existing discipline if editing
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM disciplines WHERE id = ?");
    $stmt->execute([$id]);
    $discipline = $stmt->fetch();
    if (!$discipline) {
        header("Location: disciplines.php");
        exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    
    if (empty($name)) {
        $error = "Discipline name is required.";
    }

    if (empty($error)) {
        try {
            if ($id) {
                // Update
                $stmt = $pdo->prepare("UPDATE disciplines SET name=?, slug=? WHERE id=?");
                $stmt->execute([$name, $slug, $id]);
                $message = "Discipline updated successfully.";
                // Refresh data
                $stmt = $pdo->prepare("SELECT * FROM disciplines WHERE id = ?");
                $stmt->execute([$id]);
                $discipline = $stmt->fetch();
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO disciplines (name, slug) VALUES (?, ?)");
                $stmt->execute([$name, $slug]);
                header("Location: disciplines.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="max-w-3xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo $id ? 'Edit Discipline' : 'Add New Discipline'; ?></h1>
        </div>
        <a href="disciplines.php" class="text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white shadow rounded-lg p-6 space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Discipline Name</label>
            <input type="text" name="name" id="name" required 
                   value="<?php echo htmlspecialchars($discipline['name'] ?? ''); ?>"
                   placeholder="e.g. Computer Science"
                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
        </div>

        <?php if ($discipline): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Slug (Auto-generated)</label>
            <input type="text" value="<?php echo htmlspecialchars($discipline['slug']); ?>" disabled
                   class="mt-1 block w-full border border-gray-300 bg-gray-50 rounded-md shadow-sm py-2 px-3 text-gray-500 sm:text-sm">
        </div>
        <?php endif; ?>

        <div class="pt-5 border-t border-gray-200">
            <div class="flex justify-end">
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <?php echo $id ? 'Update Discipline' : 'Create Discipline'; ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
