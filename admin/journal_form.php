<?php
require_once 'includes/auth_check.php';
require_once '../config/db.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
$journal = null;
$message = '';
$error = '';

// Fetch existing journal if editing
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM journals WHERE id = ?");
    $stmt->execute([$id]);
    $journal = $stmt->fetch();
    if (!$journal) {
        header("Location: journals.php");
        exit;
    }
}

// Fetch Disciplines for dropdown
$disciplines = $pdo->query("SELECT * FROM disciplines ORDER BY name")->fetchAll();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $discipline_id = $_POST['discipline_id'];
    $detail_link = trim($_POST['detail_link']);
    
    // Image Upload
    $image_path = $journal['image_path'] ?? 'assets/images/sample-journal.png';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/';
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image_path = 'assets/images/' . $fileName;
        } else {
            $error = "Failed to upload image.";
        }
    }

    if (empty($error)) {
        try {
            if ($id) {
                // Update
                $stmt = $pdo->prepare("UPDATE journals SET title=?, description=?, discipline_id=?, detail_link=?, image_path=? WHERE id=?");
                $stmt->execute([$title, $description, $discipline_id, $detail_link, $image_path, $id]);
                $message = "Journal updated successfully.";
                // Refresh data
                $stmt = $pdo->prepare("SELECT * FROM journals WHERE id = ?");
                $stmt->execute([$id]);
                $journal = $stmt->fetch();
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO journals (title, description, discipline_id, detail_link, image_path) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $description, $discipline_id, $detail_link, $image_path]);
                header("Location: journals.php");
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
            <h1 class="text-3xl font-bold text-gray-900"><?php echo $id ? 'Edit Journal' : 'Add New Journal'; ?></h1>
        </div>
        <a href="journals.php" class="text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6 space-y-6">
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Journal Title</label>
            <input type="text" name="title" id="title" required 
                   value="<?php echo htmlspecialchars($journal['title'] ?? ''); ?>"
                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
        </div>

        <div>
            <label for="discipline_id" class="block text-sm font-medium text-gray-700">Discipline</label>
            <select name="discipline_id" id="discipline_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                <?php foreach ($disciplines as $d): ?>
                    <option value="<?php echo $d['id']; ?>" <?php echo ($journal && $journal['discipline_id'] == $d['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="4"
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"><?php echo htmlspecialchars($journal['description'] ?? ''); ?></textarea>
        </div>

        <div>
            <label for="detail_link" class="block text-sm font-medium text-gray-700">Detail Link (URL)</label>
            <input type="text" name="detail_link" id="detail_link" 
                   value="<?php echo htmlspecialchars($journal['detail_link'] ?? '#'); ?>"
                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Cover Image</label>
            <div class="mt-1 flex items-center">
                <?php if (isset($journal['image_path'])): ?>
                    <img src="../<?php echo htmlspecialchars($journal['image_path']); ?>" alt="Current Cover" class="h-12 w-12 rounded overflow-hidden object-cover mr-4">
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-primary hover:file:bg-orange-100">
            </div>
            <p class="mt-2 text-xs text-gray-500">Leave empty to keep current image.</p>
        </div>

        <div class="pt-5 border-t border-gray-200">
            <div class="flex justify-end">
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <?php echo $id ? 'Update Journal' : 'Create Journal'; ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
