<?php
include '../../layout/applicantLayout.php';

$applicationsResultsContent = '
<div class="p-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Application Results</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-check-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Application Results</h1>
  </div>

  <!-- Results Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Result</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Remarks</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">
        <tr>
          <td class="px-6 py-4">UI/UX Designer</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs">Hired</span>
          </td>
          <td class="px-6 py-4">Congratulations! You have been selected for the position.</td>
          <td class="px-6 py-4">
            <a href="view_result.php?id=1" class="text-indigo-600 hover:underline">View Details</a>
          </td>
        </tr>
        <tr>
          <td class="px-6 py-4">Mobile App Developer</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs">Not Selected</span>
          </td>
          <td class="px-6 py-4">Thank you for applying. We encourage you to apply for other openings.</td>
          <td class="px-6 py-4">
            <a href="view_result.php?id=2" class="text-indigo-600 hover:underline">View Details</a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  

</div>
';

applicantLayout($applicationsResultsContent);
?>
