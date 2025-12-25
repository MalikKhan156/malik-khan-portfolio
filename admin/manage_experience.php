<?php
// Include config for DB connection and authentication
include __DIR__ . '/../includes/config.php'; 
include __DIR__ . '/../includes/auth.php';   
include __DIR__ . '/../includes/header.php'; 

// Handle form submission for adding/editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $company = trim($_POST['company']);
    $description = trim($_POST['description']);
    $start_date = $_POST['start_date'];
    $current_job = isset($_POST['current_job']) ? 1 : 0;
    $end_date = $current_job ? null : $_POST['end_date'];
    $display_order = $_POST['display_order'];

    if (isset($_POST['edit_id'])) {
        // Update existing experience
        $id = $_POST['edit_id'];
        $stmt = $pdo->prepare("UPDATE experience SET title=?, company=?, description=?, start_date=?, end_date=?, current_job=?, display_order=? WHERE id=?");
        $stmt->execute([$title, $company, $description, $start_date, $end_date, $current_job, $display_order, $id]);
        $success = "Experience updated successfully!";
    } else {
        // Add new experience
        $stmt = $pdo->prepare("INSERT INTO experience (title, company, description, start_date, end_date, current_job, display_order) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$title, $company, $description, $start_date, $end_date, $current_job, $display_order]);
        $success = "Experience added successfully!";
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM experience WHERE id=?");
    $stmt->execute([$id]);
    $success = "Experience deleted successfully!";
}

// Get all experiences
$stmt = $pdo->query("SELECT * FROM experience ORDER BY display_order, end_date DESC");
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get experience for editing if edit_id is set
$editExperience = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM experience WHERE id=?");
    $stmt->execute([$id]);
    $editExperience = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Manage Experience</h1>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
        ✅ <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Form -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editExperience ? 'Edit' : 'Add' ?> Experience</h2>
        
        <form method="POST" class="space-y-4">
            <?php if ($editExperience): ?>
                <input type="hidden" name="edit_id" value="<?= $editExperience['id'] ?>">
            <?php endif; ?>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="title">Job Title</label>
                <input type="text" id="title" name="title" required 
                    value="<?= $editExperience ? htmlspecialchars($editExperience['title']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="company">Company</label>
                <input type="text" id="company" name="company" required 
                    value="<?= $editExperience ? htmlspecialchars($editExperience['company']) : '' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= $editExperience ? htmlspecialchars($editExperience['description']) : '' ?></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" required 
                        value="<?= $editExperience ? htmlspecialchars($editExperience['start_date']) : '' ?>"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                
                <div id="end_date_field" style="<?= ($editExperience && $editExperience['current_job']) ? 'display:none;' : '' ?>">
                    <label class="block text-gray-700 font-semibold mb-2" for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" 
                        value="<?= ($editExperience && !$editExperience['current_job']) ? htmlspecialchars($editExperience['end_date']) : '' ?>"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>
            
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" id="current_job" name="current_job" 
                        <?= ($editExperience && $editExperience['current_job']) ? 'checked' : '' ?>
                        onchange="toggleEndDate(this)"
                        class="form-checkbox h-5 w-5 text-blue-600">
                    <span class="ml-2 text-gray-700">Current Job</span>
                </label>
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="display_order">Display Order</label>
                <input type="number" id="display_order" name="display_order" 
                    value="<?= $editExperience ? htmlspecialchars($editExperience['display_order']) : '0' ?>"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div class="flex items-center gap-2 flex-wrap">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editExperience ? 'Update' : 'Add' ?> Experience
                </button>
                <?php if ($editExperience): ?>
                    <a href="manage_experience.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- List -->
    <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Experience List</h2>
        
        <?php if (count($experiences) > 0): ?>
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-2 border">Title</th>
                        <th class="px-4 py-2 border">Company</th>
                        <th class="px-4 py-2 border">Period</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php foreach ($experiences as $exp): ?>
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($exp['title']) ?></td>
                        <td class="px-4 py-2 border"><?= htmlspecialchars($exp['company']) ?></td>
                        <td class="px-4 py-2 border">
                            <?= date('M Y', strtotime($exp['start_date'])) ?> - 
                            <?= $exp['current_job'] ? 'Present' : date('M Y', strtotime($exp['end_date'])) ?>
                        </td>
                        <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                            <a href="manage_experience.php?edit=<?= $exp['id'] ?>" 
                               class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="manage_experience.php?delete=<?= $exp['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this experience?');" 
                               class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No experience entries found.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleEndDate(checkbox) {
    const endDateField = document.getElementById('end_date_field');
    endDateField.style.display = checkbox.checked ? 'none' : 'block';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
