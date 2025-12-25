<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/header.php';

// Handle add/update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $icon = $_POST['icon'] ?? '';
    $technologies = $_POST['technologies'] ?? '';
    $project_link = trim($_POST['project_link']);
    $display_order = $_POST['display_order'] ?? 0;

    if (isset($_POST['edit_id'])) {
        $id = $_POST['edit_id'];
        $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, icon=?, technologies=?, project_link=?, display_order=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $technologies, $project_link, $display_order, $id]);
        $success = "Project updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, icon, technologies, project_link, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $icon, $technologies, $project_link, $display_order]);
        $success = "Project added successfully!";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id=?");
    $stmt->execute([$id]);
    $success = "Project deleted successfully!";
}

// Get all projects
$stmt = $pdo->query("SELECT * FROM projects ORDER BY display_order ASC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get project for edit
$editProject = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id=?");
    $stmt->execute([$id]);
    $editProject = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Manage Projects</h1>

<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
    ✅ <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- Form -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editProject ? 'Edit' : 'Add'; ?> Project</h2>

        <form method="POST" class="space-y-4">
            <?php if ($editProject): ?>
                <input type="hidden" name="edit_id" value="<?= $editProject['id']; ?>">
            <?php endif; ?>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Project Title</label>
                <input type="text" name="title" required
                    value="<?= $editProject ? htmlspecialchars($editProject['title']) : ''; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= $editProject ? htmlspecialchars($editProject['description']) : ''; ?></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Technologies (comma separated)</label>
                <input type="text" name="technologies"
                    value="<?= $editProject ? htmlspecialchars($editProject['technologies']) : ''; ?>"
                    placeholder="HTML,CSS,JS,PHP"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">FontAwesome Icon</label>
                <input type="text" name="icon"
                    value="<?= $editProject ? htmlspecialchars($editProject['icon']) : ''; ?>"
                    placeholder="fas fa-code"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Project Link</label>
                <input type="url" name="project_link"
                    value="<?= $editProject ? htmlspecialchars($editProject['project_link']) : ''; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Display Order</label>
                <input type="number" name="display_order"
                    value="<?= $editProject ? htmlspecialchars($editProject['display_order']) : '0'; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editProject ? 'Update' : 'Add'; ?> Project
                </button>
                <?php if ($editProject): ?>
                    <a href="manage_projects.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Projects List</h2>
        <?php if(count($projects)>0): ?>
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-2 border">Title</th>
                        <th class="px-4 py-2 border">Technologies</th>
                        <th class="px-4 py-2 border">Icon</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php foreach($projects as $p): ?>
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($p['title']); ?></td>
                        <td class="px-4 py-2 border"><?= htmlspecialchars($p['technologies']); ?></td>
                        <td class="px-4 py-2 border"><i class="<?= htmlspecialchars($p['icon']); ?>"></i></td>
                        <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                            <a href="?edit=<?= $p['id']; ?>" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="?delete=<?= $p['id']; ?>" onclick="return confirm('Are you sure?');" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No projects found.</p>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
