<?php
include '../../layout/applicantLayout.php';

$dashboardContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bxs-dashboard text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applicant Dashboard</h1>
  </div>

  <!-- Quick Stats Section -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow p-4">
      <h3 class="text-lg font-semibold text-gray-700">Applications Submitted</h3>
      <p class="text-3xl font-bold text-indigo-600 mt-2">12</p>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
      <h3 class="text-lg font-semibold text-gray-700">Interviews Scheduled</h3>
      <p class="text-3xl font-bold text-green-600 mt-2">3</p>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
      <h3 class="text-lg font-semibold text-gray-700">Pending Results</h3>
      <p class="text-3xl font-bold text-yellow-600 mt-2">2</p>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Activity</h2>
    <ul class="space-y-3">
      <li class="flex items-center justify-between text-gray-600">
        <span>Applied for Frontend Developer</span>
        <span class="text-sm text-gray-500">2 days ago</span>
      </li>
      <li class="flex items-center justify-between text-gray-600">
        <span>Interview Scheduled for UX Designer</span>
        <span class="text-sm text-gray-500">3 days ago</span>
      </li>
      <li class="flex items-center justify-between text-gray-600">
        <span>Result Pending for Backend Developer</span>
        <span class="text-sm text-gray-500">5 days ago</span>
      </li>
    </ul>
  </div>

</div>
';

applicantLayout($dashboardContent);
?>
