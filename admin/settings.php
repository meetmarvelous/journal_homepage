<?php
require_once 'includes/auth_check.php';
require_once '../config/db.php';
include 'includes/header.php';

$message = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value");
        
        foreach ($_POST['settings'] as $key => $value) {
            $stmt->execute(['key' => $key, 'value' => $value]);
        }
        $message = "Settings updated successfully!";
    } catch (PDOException $e) {
        $message = "Error updating settings: " . $e->getMessage();
    }
}

// Fetch Current Settings
$settings = [];
$stmt = $pdo->query("SELECT * FROM site_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Site Settings</h1>
        <p class="mt-1 text-sm text-gray-500">Manage homepage content and global configurations.</p>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white shadow rounded-lg p-6">
        <div class="space-y-6">
            <div>
                <label for="site_title" class="block text-sm font-medium text-gray-700">Site Title</label>
                <input type="text" name="settings[site_title]" id="site_title" 
                       value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>"
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>

            <div>
                <label for="welcome_message" class="block text-sm font-medium text-gray-700">Welcome Message (Hero Title)</label>
                <input type="text" name="settings[welcome_message]" id="welcome_message" 
                       value="<?php echo htmlspecialchars($settings['welcome_message'] ?? ''); ?>"
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>

            <div>
                <label for="welcome_subtext" class="block text-sm font-medium text-gray-700">Welcome Subtext</label>
                <textarea name="settings[welcome_subtext]" id="welcome_subtext" rows="3"
                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"><?php echo htmlspecialchars($settings['welcome_subtext'] ?? ''); ?></textarea>
            </div>

            <div>
                <label for="contact_email" class="block text-sm font-medium text-gray-700">Contact Email</label>
                <input type="email" name="settings[contact_email]" id="contact_email" 
                       value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>"
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Social Media Links</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="social_twitter" class="block text-sm font-medium text-gray-700">Twitter URL</label>
                        <input type="url" name="settings[social_twitter]" id="social_twitter" 
                               value="<?php echo htmlspecialchars($settings['social_twitter'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    </div>
                    <div>
                        <label for="social_linkedin" class="block text-sm font-medium text-gray-700">LinkedIn URL</label>
                        <input type="url" name="settings[social_linkedin]" id="social_linkedin" 
                               value="<?php echo htmlspecialchars($settings['social_linkedin'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    </div>
                    <div>
                        <label for="social_facebook" class="block text-sm font-medium text-gray-700">Facebook URL</label>
                        <input type="url" name="settings[social_facebook]" id="social_facebook" 
                               value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    </div>
                </div>

            <div class="pt-5">
                <div class="flex justify-end">
                    <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Save Settings
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
