<?php
// Include config for DB connection and base URL
include __DIR__ . '/../includes/config.php'; 
include __DIR__ . '/../includes/header.php'; 

// Define uploads directory (already exists in config)
$targetDir = $uploadsDir; // from config.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Get current about data
    $aboutStmt = $pdo->query("SELECT * FROM about LIMIT 1");
    $about = $aboutStmt->fetch(PDO::FETCH_ASSOC);

    $imagePath = $about['image_path'] ?? null;
    $cvPath = $about['cv_path'] ?? null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                // Delete old image
                if ($imagePath && file_exists(__DIR__ . '/../' . $imagePath)) {
                    unlink(__DIR__ . '/../' . $imagePath);
                }
                $imagePath = 'uploads/' . $fileName; // relative path for frontend
            }
        } else {
            $error = "Only JPG, PNG, GIF files are allowed!";
        }
    }

    // Handle CV upload
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $cvFileName = time() . '_' . basename($_FILES['cv']['name']);
        $targetFile = $targetDir . $cvFileName;

        if ($_FILES['cv']['type'] == 'application/pdf') {
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFile)) {
                // Delete old CV
                if ($cvPath && file_exists(__DIR__ . '/../' . $cvPath)) {
                    unlink(__DIR__ . '/../' . $cvPath);
                }
                $cvPath = 'uploads/' . $cvFileName; // relative path
            }
        } else {
            $error = "Only PDF files are allowed for CV!";
        }
    }

    // Update or insert
    if ($about) {
        $stmt = $pdo->prepare("UPDATE about SET title=?, content=?, image_path=?, cv_path=? WHERE id=?");
        $stmt->execute([$title, $content, $imagePath, $cvPath, $about['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO about (title, content, image_path, cv_path) VALUES (?,?,?,?)");
        $stmt->execute([$title, $content, $imagePath, $cvPath]);
    }

    $success = "About section updated successfully!";
}

// Fetch latest about data
$aboutStmt = $pdo->query("SELECT * FROM about LIMIT 1");
$about = $aboutStmt->fetch(PDO::FETCH_ASSOC);
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">
    Manage About Section
</h1>


<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
    ✅ <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 shadow-md">
    ⚠️ <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" 
      class="bg-white p-6 rounded-lg shadow-lg max-w-3xl mx-auto">

    <!-- Title -->
    <div class="mb-5">
        <label for="title" class="block text-gray-700 font-semibold mb-2">Title</label>
        <input type="text" id="title" name="title" required
               value="<?= $about['title'] ?? '' ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <!-- Content -->
    <div class="mb-5">
        <label for="content" class="block text-gray-700 font-semibold mb-2">Content</label>
        <textarea id="content" name="content" rows="6" required
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= $about['content'] ?? '' ?></textarea>
    </div>

    <!-- Profile Image -->
    <div class="mb-6">
        <label for="image" class="block text-gray-700 font-semibold mb-2">Profile Image</label>
        <input type="file" id="image" name="image" accept="image/*" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

        <?php if (!empty($about['image_path'])): ?>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-4">
            <p class="text-sm text-gray-600">Current image:</p>
            <img src="<?= $baseUrl . htmlspecialchars($about['image_path']) ?>" 
                 alt="Profile" 
                 class="h-32 w-32 object-cover rounded-lg shadow-md border border-gray-200">
        </div>
        <?php endif; ?>
    </div>

    <!-- CV Upload -->
    <div class="mb-6">
        <label for="cv" class="block text-gray-700 font-semibold mb-2">Upload CV (PDF only)</label>
        <input type="file" id="cv" name="cv" accept="application/pdf" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

        <?php if (!empty($about['cv_path'])): ?>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-4">
            <p class="text-sm text-gray-600">Current CV:</p>
            <div class="flex gap-3">
                <a href="<?= $baseUrl . htmlspecialchars($about['cv_path']) ?>" 
                   target="_blank" 
                   class="text-blue-600 hover:text-blue-800 font-semibold underline">View CV</a>
                <a href="<?= $baseUrl . htmlspecialchars($about['cv_path']) ?>" 
                   download 
                   class="text-green-600 hover:text-green-800 font-semibold underline">Download CV</a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="text-center">
        <button type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition">
            Update
        </button>
    </div>
</form>


<?php include __DIR__ . '/../includes/footer.php'; ?>
