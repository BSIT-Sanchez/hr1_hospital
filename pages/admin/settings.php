<?php
include '../../layout/adminLayout.php'; // Layout wrapper
?>

<?php
adminLayout('
<div class="p-6">

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-cog text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">System Settings</h1>
  </div>

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-cog text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Settings</span>
  </nav>

  <!-- Settings Form -->
  <form class="bg-white p-6 rounded-xl shadow-md border border-gray-200 space-y-6">

    <!-- System Logo -->
    <div>
      <label class="font-semibold text-gray-700">System Logo</label>
      <input type="file" class="mt-2">
      <div class="mt-2">
        <div class="h-16 w-16 bg-gray-200 rounded border flex items-center justify-center text-gray-500">Logo</div>
      </div>
    </div>

    <!-- System Name -->
    <div>
      <label class="font-semibold text-gray-700">System Name</label>
      <input type="text" placeholder="Enter system name" class="w-full border px-3 py-2 rounded mt-2">
    </div>

    <!-- Sidebar Names -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="font-semibold text-gray-700">Dashboard Name</label>
        <input type="text" placeholder="Dashboard" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div>
        <label class="font-semibold text-gray-700">Applicants Name</label>
        <input type="text" placeholder="Applicants" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div>
        <label class="font-semibold text-gray-700">Recruitment Name</label>
        <input type="text" placeholder="Recruitment" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div>
        <label class="font-semibold text-gray-700">Onboarding Name</label>
        <input type="text" placeholder="Onboarding" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div>
        <label class="font-semibold text-gray-700">Performance Name</label>
        <input type="text" placeholder="Performance" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div>
        <label class="font-semibold text-gray-700">Recognition Name</label>
        <input type="text" placeholder="Recognition" class="w-full border px-3 py-2 rounded mt-2">
      </div>
    </div>

    <!-- Save Button -->
    <div>
      <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        Save Changes
      </button>
    </div>

  </form>

</div>
');
?>
