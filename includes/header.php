<?php
include __DIR__ . '/config.php';
include __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans bg-gray-100">

<!-- Top Header -->
<header class="bg-gray-800 text-white shadow-md sticky top-0 z-50">
  <div class="container mx-auto flex items-center justify-between px-4 py-3">
    <a href="dashboard.php" class="font-bold text-lg">Portfolio Admin</a>

    <!-- Desktop Menu -->
    <nav class="hidden md:flex space-x-4 items-center">
      <a href="dashboard.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
      <a href="manage_about.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-user mr-1"></i> About</a>
      <a href="manage_experience.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-briefcase mr-1"></i> Experience</a>
      <a href="manage_education.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-graduation-cap mr-1"></i> Education</a>
      <a href="manage_certificates.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-certificate mr-1"></i> Certificates</a>
      <a href="manage_skills.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-tools mr-1"></i> Skills</a>
      <a href="manage_projects.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-project-diagram mr-1"></i> Projects</a>
      <a href="manage_contact.php" class="px-3 py-2 rounded hover:bg-gray-700"><i class="fas fa-address-card mr-1"></i> Contact</a>
      <a href="logout.php" class="px-3 py-2 rounded text-red-400 hover:bg-gray-700"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
    </nav>

    <!-- Mobile Menu Button -->
    <button id="mobile-menu-btn" class="md:hidden px-3 py-2 rounded bg-gray-700">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden bg-gray-800 text-white">
    <a href="dashboard.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
    <a href="manage_about.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-user mr-1"></i> About</a>
    <a href="manage_experience.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-briefcase mr-1"></i> Experience</a>
    <a href="manage_education.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-graduation-cap mr-1"></i> Education</a>
    <a href="manage_certificates.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-certificate mr-1"></i> Certificates</a>
    <a href="manage_skills.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-tools mr-1"></i> Skills</a>
    <a href="manage_projects.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-project-diagram mr-1"></i> Projects</a>
    <a href="manage_contact.php" class="block px-4 py-2 hover:bg-gray-700"><i class="fas fa-address-card mr-1"></i> Contact</a>
    <a href="logout.php" class="block px-4 py-2 text-red-400 hover:bg-gray-700"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
  </div>
</header>

<!-- Main Content -->
<div class="container mx-auto p-6">