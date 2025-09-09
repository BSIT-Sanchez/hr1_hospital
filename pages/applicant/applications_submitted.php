<?php
include '../../layout/applicantLayout.php';

$applicationsContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Applications Submitted</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-file text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applications Submitted</h1>
  </div>

  <!-- Applications Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Date Applied</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">
        <tr>
          <td class="px-6 py-4">Frontend Developer</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs">Pending</span>
          </td>
          <td class="px-6 py-4">Aug 15, 2025</td>
          <td class="px-6 py-4 flex gap-3">
            <a href="view_application.php?id=1" class="text-indigo-600 hover:underline">View</a>
            <a href="edit_application.php?id=1" class="text-yellow-600 hover:underline">Edit</a>
            <a href="withdraw_application.php?id=1" class="text-red-600 hover:underline">Withdraw</a>
          </td>
        </tr>

        <tr>
          <td class="px-6 py-4">Backend Developer</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs">Interview</span>
          </td>
          <td class="px-6 py-4">Aug 10, 2025</td>
          <td class="px-6 py-4 flex gap-3">
            <a href="view_application.php?id=2" class="text-indigo-600 hover:underline">View</a>
            <a href="edit_application.php?id=2" class="text-yellow-600 hover:underline">Edit</a>
            <a href="withdraw_application.php?id=2" class="text-red-600 hover:underline">Withdraw</a>
          </td>
        </tr>

        <tr>
          <td class="px-6 py-4">UI/UX Designer</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-purple-100 text-purple-600 rounded-full text-xs">Under Review</span>
          </td>
          <td class="px-6 py-4">Aug 01, 2025</td>
          <td class="px-6 py-4 flex gap-3">
            <a href="view_application.php?id=3" class="text-indigo-600 hover:underline">View</a>
            <a href="edit_application.php?id=3" class="text-yellow-600 hover:underline">Edit</a>
            <a href="withdraw_application.php?id=3" class="text-red-600 hover:underline">Withdraw</a>
          </td>
        </tr>
      </tbody>
    </table>

   

  </div>

</div>
';

applicantLayout($applicationsContent);
?>
