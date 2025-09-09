<?php
include '../../layout/adminLayout.php'; // Layout wrapper
?>

<?php
adminLayout('
<div class="p-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-user-check text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Receive Applications</span>
  </nav>

  <!-- Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-folder-open text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Received Applications</h1>
  </div>

  <!-- Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-6">
      Below is the list of received applications. You can review, verify, and update their status.
    </p>

    <!-- Sample Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border border-gray-200 rounded-lg">
        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Applicant Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Date Received</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Action</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">John Doe</td>
            <td class="px-4 py-2 border-b">Nurse</td>
            <td class="px-4 py-2 border-b">2025-08-20</td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Pending Review</span>
            </td>
            <td class="px-4 py-2 border-b">
              <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">View</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">Jane Smith</td>
            <td class="px-4 py-2 border-b">Medical Technologist</td>
            <td class="px-4 py-2 border-b">2025-08-21</td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Verified</span>
            </td>
            <td class="px-4 py-2 border-b">
              <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">View</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Add Entry Button -->
    <div class="mt-6">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + New Application Entry
      </button>
    </div>
  </div>
</div>
');
?>
