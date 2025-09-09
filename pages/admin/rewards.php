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
    <i class="bx bx-gift text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Rewards</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-wallet text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Employee Rewards</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      This section manages employee rewards, bonuses, and incentive programs.
    </p>

    <!-- Add Reward Button -->
    <div class="mb-4 flex justify-end">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + Add Reward
      </button>
    </div>

    <!-- Sample Rewards Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Employee Name</th>
            <th class="px-4 py-2 border-b">Department</th>
            <th class="px-4 py-2 border-b">Reward Type</th>
            <th class="px-4 py-2 border-b">Amount</th>
            <th class="px-4 py-2 border-b">Date</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">Maria Lopez</td>
            <td class="px-4 py-2 border-b">Nursing</td>
            <td class="px-4 py-2 border-b">Performance Bonus</td>
            <td class="px-4 py-2 border-b">₱5,000</td>
            <td class="px-4 py-2 border-b">2025-08-01</td>
            <td class="px-4 py-2 border-b flex gap-2">
              <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">View</button>
              <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Remove</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">John Reyes</td>
            <td class="px-4 py-2 border-b">Admin</td>
            <td class="px-4 py-2 border-b">Gift Voucher</td>
            <td class="px-4 py-2 border-b">₱2,500</td>
            <td class="px-4 py-2 border-b">2025-07-15</td>
            <td class="px-4 py-2 border-b flex gap-2">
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
