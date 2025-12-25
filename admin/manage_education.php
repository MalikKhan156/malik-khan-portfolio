<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/header.php';

// Handle form submission for adding/editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $degree = trim($_POST['degree']);
    $institution = trim($_POST['institution']);
    $description = trim($_POST['description']);
    $completion_year = $_POST['completion_year']; // YYYY-MM from input[type=month]
    $display_order = $_POST['display_order'];

    if (!empty($completion_year)) {
        $completion_year = $completion_year . '-01';
    }

    if (isset($_POST['edit_id'])) {
        $id = $_POST['edit_id'];
        $stmt = $pdo->prepare("UPDATE education SET degree = ?, institution = ?, description = ?, completion_year = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$degree, $institution, $description, $completion_year, $display_order, $id]);
        $success = "Education updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO education (degree, institution, description, completion_year, display_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$degree, $institution, $description, $completion_year, $display_order]);
        $success = "Education added successfully!";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM education WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Education deleted successfully!";
}

// Get all education entries
$stmt = $pdo->query("SELECT * FROM education ORDER BY display_order, completion_year DESC");
$educations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get entry for editing
$editEducation = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
    $stmt->execute([$id]);
    $editEducation = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Manage Education</h1>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
        ✅ <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Form -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editEducation ? 'Edit' : 'Add' ?> Education</h2>

        <form method="POST" class="space-y-4">
            <?php if ($editEducation): ?>
                <input type="hidden" name="edit_id" value="<?= $editEducation['id'] ?>">
            <?php endif; ?>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="degree">Degree</label>
                <input type="text" id="degree" name="degree" required
                    value="<?= $editEducation ? htmlspecialchars($editEducation['degree']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="institution">Institution</label>
                <input type="text" id="institution" name="institution" required
                    value="<?= $editEducation ? htmlspecialchars($editEducation['institution']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= $editEducation ? htmlspecialchars($editEducation['description']) : '' ?></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="completion_year">Completion Month & Year</label>
                <input type="month" id="completion_year" name="completion_year"
                    value="<?= $editEducation ? date('Y-m', strtotime($editEducation['completion_year'])) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="display_order">Display Order</label>
                <input type="number" id="display_order" name="display_order"
                    value="<?= $editEducation ? htmlspecialchars($editEducation['display_order']) : '0' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editEducation ? 'Update' : 'Add' ?> Education
                </button>
                <?php if ($editEducation): ?>
                    <a href="manage_education.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Education List</h2>

        <?php if (count($educations) > 0): ?>
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-2 border">Degree</th>
                        <th class="px-4 py-2 border">Institution</th>
                        <th class="px-4 py-2 border">Completion</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php foreach ($educations as $edu): ?>
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($edu['degree']) ?></td>
                        <td class="px-4 py-2 border"><?= htmlspecialchars($edu['institution']) ?></td>
                        <td class="px-4 py-2 border"><?= htmlspecialchars(date('M Y', strtotime($edu['completion_year']))) ?></td>
                        <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                            <a href="manage_education.php?edit=<?= $edu['id'] ?>" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="manage_education.php?delete=<?= $edu['id'] ?>" onclick="return confirm('Are you sure you want to delete this education?');" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No education entries found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
