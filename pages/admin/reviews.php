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
    <i class="bx bx-line-chart text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Performance Reviews</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-star text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Employee Performance Reviews</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      This section allows you to track and manage performance reviews of employees.
    </p>

    <!-- Add Review Button -->
    <div class="mb-4 flex justify-end">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + Add Review
      </button>
    </div>

    <!-- Sample Performance Reviews Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Employee Name</th>
            <th class="px-4 py-2 border-b">Department</th>
            <th class="px-4 py-2 border-b">Review Date</th>
            <th class="px-4 py-2 border-b">Rating</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">Maria Lopez</td>
            <td class="px-4 py-2 border-b">Nursing</td>
            <td class="px-4 py-2 border-b">2025-08-01</td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs">4.2</span>
            </td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 bg-green-200 text-green-800 rounded-full text-xs">Completed</span>
            </td>
            <td class="px-4 py-2 border-b">
              <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">View</button>
              <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Remove</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">John Reyes</td>
            <td class="px-4 py-2 border-b">Admin</td>
            <td class="px-4 py-2 border-b">2025-08-05</td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs">3.8</span>
            </td>
            <td class="px-4 py-2 border-b">
              <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs">Pending</span>
            </td>
            <td class="px-4 py-2 border-b">
              <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">View</button>
              <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Remove</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</div>
');
?>
