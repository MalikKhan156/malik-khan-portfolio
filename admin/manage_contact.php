<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/auth.php';
include __DIR__ . '/../includes/header.php';

// ======================
// Contact Info Handling
// ======================
$contactStmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
$contact = $contactStmt->fetch(PDO::FETCH_ASSOC);
$contact_id = $contact['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    $address = $_POST['address'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $dob     = $_POST['dob'];
    $gender  = $_POST['gender'];

    if (!empty($_POST['edit_id'])) {
        $stmt = $pdo->prepare("UPDATE contact_info SET address=?, phone=?, email=?, dob=?, gender=? WHERE id=?");
        $stmt->execute([$address, $phone, $email, $dob, $gender, $_POST['edit_id']]);
        $success_contact = "Contact Info updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_info (address, phone, email, dob, gender) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$address, $phone, $email, $dob, $gender]);
        $success_contact = "Contact Info added successfully!";
        $contact_id = $pdo->lastInsertId();
    }

    $contactStmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
    $contact = $contactStmt->fetch(PDO::FETCH_ASSOC);
}

// ======================
// Interests Handling
// ======================
$interests = [];
if ($contact_id) {
    $stmt = $pdo->prepare("SELECT * FROM interests WHERE contact_id=?");
    $stmt->execute([$contact_id]);
    $interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$editInterest = null;
if (isset($_GET['edit_interest'])) {
    $id = $_GET['edit_interest'];
    $stmt = $pdo->prepare("SELECT * FROM interests WHERE id=?");
    $stmt->execute([$id]);
    $editInterest = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['interest_submit'])) {
    $name = $_POST['name'];
    $icon = $_POST['icon'] ?? '';

    if (!empty($_POST['edit_id'])) {
        $stmt = $pdo->prepare("UPDATE interests SET name=?, icon=? WHERE id=?");
        $stmt->execute([$name, $icon, $_POST['edit_id']]);
        $success_interest = "Interest updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO interests (contact_id, name, icon) VALUES (?, ?, ?)");
        $stmt->execute([$contact_id, $name, $icon]);
        $success_interest = "Interest added successfully!";
    }

    $stmt = $pdo->prepare("SELECT * FROM interests WHERE contact_id=?");
    $stmt->execute([$contact_id]);
    $interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Delete interest
if (isset($_GET['delete_interest'])) {
    $id = $_GET['delete_interest'];
    $stmt = $pdo->prepare("DELETE FROM interests WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_contact.php");
    exit;
}

// ======================
// Social Links Handling
// ======================
$socialLinks = $pdo->query("SELECT * FROM social_links ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$editSocial = null;
if (isset($_GET['edit_social'])) {
    $id = $_GET['edit_social'];
    $stmt = $pdo->prepare("SELECT * FROM social_links WHERE id=?");
    $stmt->execute([$id]);
    $editSocial = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['social_submit'])) {
    $platform   = $_POST['platform'];
    $url        = $_POST['url'];
    $icon_class = $_POST['icon_class'];

    if (!empty($_POST['edit_id'])) {
        $stmt = $pdo->prepare("UPDATE social_links SET platform=?, url=?, icon_class=? WHERE id=?");
        $stmt->execute([$platform, $url, $icon_class, $_POST['edit_id']]);
        $success_social = "Social Link updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO social_links (platform, url, icon_class) VALUES (?, ?, ?)");
        $stmt->execute([$platform, $url, $icon_class]);
        $success_social = "Social Link added successfully!";
    }

    $socialLinks = $pdo->query("SELECT * FROM social_links ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
}

// Delete social link
if (isset($_GET['delete_social'])) {
    $id = $_GET['delete_social'];
    $stmt = $pdo->prepare("DELETE FROM social_links WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_contact.php");
    exit;
}
?>

<h1 class="text-3xl font-bold mb-6 text-center text-gray-800">
    Manage Contact, Interests & Social Links
</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Contact Info -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $contact_id ? 'Edit' : 'Add' ?> Contact Info</h2>
        <?php if(isset($success_contact)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
                ✅ <?= htmlspecialchars($success_contact) ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="contact_submit" value="1">
            <?php if($contact_id): ?>
                <input type="hidden" name="edit_id" value="<?= $contact_id ?>">
            <?php endif; ?>
            <div>
                <label class="font-semibold">Address</label>
                <textarea name="address" class="border rounded-lg w-full py-2 px-3"><?= htmlspecialchars($contact['address'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="font-semibold">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone'] ?? '') ?>" class="border rounded-lg w-full py-2 px-3">
            </div>
            <div>
                <label class="font-semibold">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($contact['email'] ?? '') ?>" class="border rounded-lg w-full py-2 px-3">
            </div>
            <div>
                <label class="font-semibold">DOB</label>
                <input type="date" name="dob" value="<?= $contact['dob'] ?? '' ?>" class="border rounded-lg w-full py-2 px-3">
            </div>
            <div>
                <label class="font-semibold">Gender</label>
                <select name="gender" class="border rounded-lg w-full py-2 px-3">
                    <option value="">Select</option>
                    <option value="Male" <?= ($contact['gender']??'')=='Male'?'selected':'' ?>>Male</option>
                    <option value="Female" <?= ($contact['gender']??'')=='Female'?'selected':'' ?>>Female</option>
                    <option value="Other" <?= ($contact['gender']??'')=='Other'?'selected':'' ?>>Other</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $contact_id ? 'Update' : 'Add' ?>
                </button>
                <?php if($contact_id): ?>
                    <a href="manage_contact.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Interests -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editInterest ? 'Edit' : 'Add' ?> Interest</h2>
        <?php if(isset($success_interest)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
                ✅ <?= htmlspecialchars($success_interest) ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="interest_submit" value="1">
            <?php if($editInterest): ?>
                <input type="hidden" name="edit_id" value="<?= $editInterest['id'] ?>">
            <?php endif; ?>
            <div>
                <label class="font-semibold">Interest Name</label>
                <input type="text" name="name" value="<?= $editInterest['name'] ?? '' ?>" class="border rounded-lg w-full py-2 px-3" required>
            </div>
            <div>
                <label class="font-semibold">Icon Class</label>
                <input type="text" name="icon" value="<?= $editInterest['icon'] ?? '' ?>" class="border rounded-lg w-full py-2 px-3">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editInterest ? 'Update' : 'Add' ?>
                </button>
                <?php if($editInterest): ?>
                    <a href="manage_contact.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>

        <h3 class="text-lg font-bold mt-6">Existing Interests</h3>
        <?php if(count($interests) > 0): ?>
            <table class="min-w-full mt-2 border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1">Name</th>
                        <th class="border px-2 py-1">Icon</th>
                        <th class="border px-2 py-1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($interests as $int): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="border px-2 py-1 font-semibold"><?= htmlspecialchars($int['name']) ?></td>
                            <td class="border px-2 py-1 text-center"><i class="<?= htmlspecialchars($int['icon']) ?>"></i></td>
                            <td class="border px-2 py-1 text-center flex justify-center gap-2 flex-wrap">
                                <a href="?edit_interest=<?= $int['id'] ?>" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition flex items-center gap-1">
                                   <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete_interest=<?= $int['id'] ?>" onclick="return confirm('Delete this interest?');" 
                                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition flex items-center gap-1">
                                   <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No interests found.</p>
        <?php endif; ?>
    </div>

    <!-- Social Links -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4"><?= $editSocial ? 'Edit' : 'Add' ?> Social Link</h2>

        <?php if(isset($success_social)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-md">
                ✅ <?= htmlspecialchars($success_social) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="social_submit" value="1">
            <?php if($editSocial): ?>
                <input type="hidden" name="edit_id" value="<?= $editSocial['id'] ?>">
            <?php endif; ?>
            <div>
                <label class="font-semibold">Platform</label>
                <input type="text" name="platform" value="<?= $editSocial['platform'] ?? '' ?>" 
                       class="border rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label class="font-semibold">URL</label>
                <input type="url" name="url" value="<?= $editSocial['url'] ?? '' ?>" 
                       class="border rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label class="font-semibold">Icon Class</label>
                <input type="text" name="icon_class" value="<?= $editSocial['icon_class'] ?? '' ?>" 
                       class="border rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <?= $editSocial ? 'Update' : 'Add' ?>
                </button>
                <?php if($editSocial): ?>
                    <a href="manage_contact.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition">Cancel</a>
                <?php endif; ?>
            </div>
        </form>

        <h3 class="text-lg font-bold mt-6">Existing Social Links</h3>
        <?php if(count($socialLinks) > 0): ?>
            <div class="overflow-x-auto mt-3">
                <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                    <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                        <tr>
                            <th class="px-4 py-2 border">Platform</th>
                            <th class="px-4 py-2 border">URL</th>
                            <th class="px-4 py-2 border">Icon</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php foreach($socialLinks as $link): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2 border font-semibold"><?= htmlspecialchars($link['platform']) ?></td>
                                <td class="px-4 py-2 border text-blue-600 break-words max-w-[200px]">
                                    <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="hover:underline">
                                        <?= htmlspecialchars($link['url']) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-2 border text-center text-xl">
                                    <i class="<?= htmlspecialchars($link['icon_class']) ?>"></i>
                                </td>
                                <td class="px-4 py-2 border text-center flex flex-wrap justify-center gap-2">
                                    <a href="?edit_social=<?= $link['id'] ?>" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition flex items-center gap-1">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?delete_social=<?= $link['id'] ?>" onclick="return confirm('Delete this social link?');" 
                                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition flex items-center gap-1">
                                       <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-600 mt-2">No social links found.</p>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
