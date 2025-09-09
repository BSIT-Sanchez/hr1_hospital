<?php
include '../../layout/applicantLayout.php';

$applicationsInterviewContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Applications for Interview</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-user-voice text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applications for Interview</h1>
  </div>

  <!-- Applications Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Interview Date</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">
        <tr>
          <td class="px-6 py-4">UI/UX Designer</td>
          <td class="px-6 py-4">Aug 25, 2025 - 10:00 AM</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs">Scheduled</span>
          </td>
          <td class="px-6 py-4">
            <a href="view_interview.php?id=1" class="text-indigo-600 hover:underline">View Details</a>
          </td>
        </tr>
        <tr>
          <td class="px-6 py-4">Mobile App Developer</td>
          <td class="px-6 py-4">Aug 30, 2025 - 2:00 PM</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs">Confirmed</span>
          </td>
          <td class="px-6 py-4">
            <a href="view_interview.php?id=2" class="text-indigo-600 hover:underline">View Details</a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>



</div>
';

applicantLayout($applicationsInterviewContent);
?>
