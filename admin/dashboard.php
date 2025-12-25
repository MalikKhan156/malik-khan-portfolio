<?php 
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/config.php'; 
include __DIR__ . '/../includes/header.php'; 
?>


    <h1 class="text-3xl font-bold mb-6 text-center">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-briefcase text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600">Experience Items</h2>
                <?php $stmt = $pdo->query("SELECT COUNT(*) FROM experience"); $count = $stmt->fetchColumn(); ?>
                <p class="text-2xl font-bold"><?= $count; ?></p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-project-diagram text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600">Projects</h2>
                <?php $stmt = $pdo->query("SELECT COUNT(*) FROM projects"); $count = $stmt->fetchColumn(); ?>
                <p class="text-2xl font-bold"><?= $count; ?></p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-tools text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600">Skills</h2>
                <?php $stmt = $pdo->query("SELECT COUNT(*) FROM skills"); $count = $stmt->fetchColumn(); ?>
                <p class="text-2xl font-bold"><?= $count; ?></p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="manage_about.php" class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded text-center">
                <i class="fas fa-user text-2xl mb-2"></i>
                <p>Edit About</p>
            </a>
            <a href="manage_projects.php" class="bg-green-500 hover:bg-green-600 text-white p-4 rounded text-center">
                <i class="fas fa-project-diagram text-2xl mb-2"></i>
                <p>Manage Projects</p>
            </a>
            <a href="manage_skills.php" class="bg-purple-500 hover:bg-purple-600 text-white p-4 rounded text-center">
                <i class="fas fa-tools text-2xl mb-2"></i>
                <p>Update Skills</p>
            </a>
            <a href="../index.php" target="_blank" class="bg-gray-500 hover:bg-gray-600 text-white p-4 rounded text-center">
                <i class="fas fa-eye text-2xl mb-2"></i>
                <p>View Portfolio</p>
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
