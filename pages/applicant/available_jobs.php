<?php
include '../../layout/applicantLayout.php';

$availableJobsContent = '
<div class="p-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Available Jobs</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-briefcase text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Available Jobs</h1>
  </div>

  <!-- Search & Filter -->
  <div class="flex items-center justify-between mb-6">
    <input type="text" placeholder="Search jobs..." class="w-1/3 px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
    <select class="px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
      <option value="">All Departments</option>
      <option value="IT">IT</option>
      <option value="HR">Human Resources</option>
      <option value="Finance">Finance</option>
    </select>
  </div>

  <!-- Job Listings -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Job Card -->
    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">Frontend Developer</h2>
      <p class="text-sm text-gray-600 mb-3">IT Department</p>
      <p class="text-sm text-gray-500 mb-4">We are looking for a skilled frontend developer with experience in React and Tailwind CSS.</p>
      <a href="job_details.php?id=1" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>

    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">Backend Developer</h2>
      <p class="text-sm text-gray-600 mb-3">IT Department</p>
      <p class="text-sm text-gray-500 mb-4">Seeking an experienced backend developer with knowledge in PHP and Laravel framework.</p>
      <a href="job_details.php?id=2" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>

    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">HR Specialist</h2>
      <p class="text-sm text-gray-600 mb-3">Human Resources</p>
      <p class="text-sm text-gray-500 mb-4">We are looking for a detail-oriented HR specialist to manage recruitment and employee relations.</p>
      <a href="job_details.php?id=3" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>
  </div>

  xa

</div>
';

applicantLayout($availableJobsContent);
?>
