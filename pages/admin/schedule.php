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
    <i class="bx bx-briefcase-alt-2 text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Schedule Interviews</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-calendar-check text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Schedule Interviews</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      Manage and schedule interviews for applicants here.
    </p>

    <!-- Add New Schedule Button -->
    <div class="mb-4 flex justify-end">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + Add New Schedule
      </button>
    </div>

    <!-- Sample Interview Schedule Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Applicant Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Date</th>
            <th class="px-4 py-2 border-b">Time</th>
            <th class="px-4 py-2 border-b">Interviewer</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">Maria Lopez</td>
            <td class="px-4 py-2 border-b">Nurse</td>
            <td class="px-4 py-2 border-b">2025-08-25</td>
            <td class="px-4 py-2 border-b">10:00 AM</td>
            <td class="px-4 py-2 border-b">Dr. Santos</td>
            <td class="px-4 py-2 border-b text-green-600 font-semibold">Scheduled</td>
            <td class="px-4 py-2 border-b">
              <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Edit</button>
              <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">John Reyes</td>
            <td class="px-4 py-2 border-b">Pharmacist</td>
            <td class="px-4 py-2 border-b">2025-08-26</td>
            <td class="px-4 py-2 border-b">2:00 PM</td>
            <td class="px-4 py-2 border-b">Dr. Cruz</td>
            <td class="px-4 py-2 border-b text-yellow-600 font-semibold">Pending</td>
            <td class="px-4 py-2 border-b">
              <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Edit</button>
              <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</div>
');
?>
