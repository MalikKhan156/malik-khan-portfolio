<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/header.php';

// Handle form submission for adding/editing certificates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $institution = trim($_POST['institution']);
    $description = trim($_POST['description']);
    $completion_date = $_POST['completion_date'];
    $display_order = $_POST['display_order'];

    if (isset($_POST['edit_id'])) {
        // Update existing certificate
        $id = $_POST['edit_id'];
        $stmt = $pdo->prepare("UPDATE certificate SET title=?, institution=?, description=?, completion_date=?, display_order=? WHERE id=?");
        $stmt->execute([$title, $institution, $description, $completion_date, $display_order, $id]);
        $success = "Certificate updated successfully!";
    } else {
        // Add new certificate
        $stmt = $pdo->prepare("INSERT INTO certificate (title, institution, description, completion_date, display_order) VALUES (?,?,?,?,?)");
        $stmt->execute([$title, $institution, $description, $completion_date, $display_order]);
        $success = "Certificate added successfully!";
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM certificate WHERE id=?");
    $stmt->execute([$id]);
    $success = "Certificate deleted successfully!";
}

// Get all certificates
$stmt = $pdo->query("SELECT * FROM certificate ORDER BY display_order, completion_date DESC");
$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get certificate for editing
$editCertificate = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM certificate WHERE id=?");
    $stmt->execute([$id]);
    $editCertificate = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Manage Certificates</h1>

<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
    ✅ <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Form -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editCertificate ? 'Edit' : 'Add' ?> Certificate</h2>

        <form method="POST" class="space-y-4">
            <?php if ($editCertificate): ?>
                <input type="hidden" name="edit_id" value="<?= $editCertificate['id'] ?>">
            <?php endif; ?>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="title">Title</label>
                <input type="text" id="title" name="title" required
                    value="<?= $editCertificate ? htmlspecialchars($editCertificate['title']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="institution">Institution</label>
                <input type="text" id="institution" name="institution" required
                    value="<?= $editCertificate ? htmlspecialchars($editCertificate['institution']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= $editCertificate ? htmlspecialchars($editCertificate['description']) : '' ?></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="completion_date">Completion Date</label>
                <input type="date" id="completion_date" name="completion_date"
                    value="<?= $editCertificate ? htmlspecialchars($editCertificate['completion_date']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="display_order">Display Order</label>
                <input type="number" id="display_order" name="display_order"
                    value="<?= $editCertificate ? htmlspecialchars($editCertificate['display_order']) : '0' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editCertificate ? 'Update' : 'Add' ?> Certificate
                </button>
                <?php if ($editCertificate): ?>
                    <a href="manage_certificates.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Certificate List</h2>

        <?php if (count($certificates) > 0): ?>
        <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-2 border">Title</th>
                    <th class="px-4 py-2 border">Institution</th>
                    <th class="px-4 py-2 border">Completion Date</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php foreach ($certificates as $cert): ?>
                <tr class="hover:bg-gray-50 transition duration-200">
                    <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($cert['title']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($cert['institution']) ?></td>
                    <td class="px-4 py-2 border"><?= date('M Y', strtotime($cert['completion_date'])) ?></td>
                    <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                        <a href="manage_certificates.php?edit=<?= $cert['id'] ?>" 
                           class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="manage_certificates.php?delete=<?= $cert['id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this certificate?');" 
                           class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="text-gray-600 mt-2">No certificates found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
