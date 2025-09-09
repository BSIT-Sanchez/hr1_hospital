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
    <span class="font-semibold text-gray-700">Post Vacancy</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-briefcase-alt-2 text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Post a New Job Vacancy</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      Fill in the details below to post a new job vacancy for hospital recruitment.
    </p>

    <!-- Job Vacancy Form -->
    <form action="#" method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-1">Job Title</label>
        <input type="text" name="job_title" placeholder="Enter job title"
               class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Department</label>
        <select name="department" class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
          <option value="">Select Department</option>
          <option value="nursing">Nursing</option>
          <option value="pharmacy">Pharmacy</option>
          <option value="administration">Administration</option>
          <option value="radiology">Radiology</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Job Type</label>
        <select name="job_type" class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
          <option value="">Select Type</option>
          <option value="full_time">Full-Time</option>
          <option value="part_time">Part-Time</option>
          <option value="contract">Contract</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Salary Range</label>
        <input type="text" name="salary" placeholder="e.g., 20,000 - 30,000"
               class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Job Description</label>
        <textarea name="description" rows="4" placeholder="Enter job description"
                  class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500"></textarea>
      </div>

      <div class="flex justify-end">
        <button type="submit" class="px-6 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
          Post Vacancy
        </button>
      </div>
    </form>
  </div>

</div>
');
?>
