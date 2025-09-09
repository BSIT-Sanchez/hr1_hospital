<?php
include '../../layout/adminLayout.php'; // Layout wrapper
?>

<?php
adminLayout('
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-user text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Profile</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-user-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
  </div>

  <!-- Profile Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 max-w-3xl mx-auto">
    
    <div class="flex flex-col md:flex-row items-center md:items-start gap-6 mb-6">
      <!-- Profile Avatar -->
      <div class="w-28 h-28 rounded-full bg-slate-700 flex items-center justify-center text-white font-bold text-4xl">
        LS
      </div>

      <!-- Profile Details -->
      <div class="flex-1">
        <h2 class="text-xl font-semibold text-gray-800">Lando Sanchez</h2>
        <p class="text-gray-600">Role: Admin</p>
        <p class="text-gray-600">Department: Human Resources</p>
        <p class="text-gray-600">Email: lando.sanchez@example.com</p>
        <p class="text-gray-600">Phone: +63 912 345 6789</p>
      </div>
    </div>

    <!-- Edit Profile Button -->
    <div class="flex justify-end">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        Edit Profile
      </button>
    </div>

  </div>
</div>
');
?>
