<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category = $_POST['category'];
    $percentage = $_POST['percentage'];
    $display_order = $_POST['display_order'];
    $icon = $_POST['icon'] ?? '';

    if (isset($_POST['edit_id'])) {
        $id = $_POST['edit_id'];
        $stmt = $pdo->prepare("UPDATE skills SET name=?, category=?, percentage=?, display_order=?, icon=? WHERE id=?");
        $stmt->execute([$name, $category, $percentage, $display_order, $icon, $id]);
        $success = "Skill updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO skills (name, category, percentage, display_order, icon) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $category, $percentage, $display_order, $icon]);
        $success = "Skill added successfully!";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id=?");
    $stmt->execute([$id]);
    $success = "Skill deleted successfully!";
}

// Get all skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY category, display_order");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get skill for edit
$editSkill = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id=?");
    $stmt->execute([$id]);
    $editSkill = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Manage Skills</h1>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
        ✅ <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Form -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editSkill ? 'Edit' : 'Add'; ?> Skill</h2>
        
        <form method="POST" class="space-y-4">
            <?php if ($editSkill): ?>
                <input type="hidden" name="edit_id" value="<?= $editSkill['id']; ?>">
            <?php endif; ?>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Skill Name</label>
                <input type="text" name="name" required
                    value="<?= $editSkill ? htmlspecialchars($editSkill['name']) : ''; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Category</label>
                <select name="category" required
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="frontend" <?= $editSkill && $editSkill['category']=='frontend'?'selected':''; ?>>Frontend</option>
                    <option value="backend" <?= $editSkill && $editSkill['category']=='backend'?'selected':''; ?>>Backend</option>
                    <option value="other" <?= $editSkill && $editSkill['category']=='other'?'selected':''; ?>>Other</option>
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Percentage (0-100)</label>
                <input type="number" name="percentage" min="0" max="100" required
                    value="<?= $editSkill ? htmlspecialchars($editSkill['percentage']) : ''; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Display Order</label>
                <input type="number" name="display_order"
                    value="<?= $editSkill ? htmlspecialchars($editSkill['display_order']) : '0'; ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Icon (FontAwesome class)</label>
                <input type="text" name="icon"
                    value="<?= $editSkill ? htmlspecialchars($editSkill['icon']) : ''; ?>"
                    placeholder="e.g., fab fa-html5, fas fa-star"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <p class="text-gray-500 text-sm mt-1">Enter FontAwesome class for this skill.</p>
            </div>
            
            <div class="flex items-center gap-2 flex-wrap">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editSkill ? 'Update' : 'Add'; ?> Skill
                </button>
                <?php if ($editSkill): ?>
                    <a href="manage_skills.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- List -->
    <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Skills List</h2>
        <?php if(count($skills)>0): ?>
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Category</th>
                        <th class="px-4 py-2 border">Percentage</th>
                        <th class="px-4 py-2 border">Icon</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php foreach($skills as $skill): ?>
                        <tr class="hover:bg-gray-50 transition duration-200">
                            <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($skill['name']); ?></td>
                            <td class="px-4 py-2 border"><?= ucfirst($skill['category']); ?></td>
                            <td class="px-4 py-2 border"><?= $skill['percentage']; ?>%</td>
                            <td class="px-4 py-2 border">
                                <?php if(!empty($skill['icon'])): ?>
                                    <i class="<?= htmlspecialchars($skill['icon']); ?>"></i>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                                <a href="?edit=<?= $skill['id']; ?>" 
                                   class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?= $skill['id']; ?>" onclick="return confirm('Are you sure?')" 
                                   class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No skills found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
