<?php
session_start();
include "config.php";

// Only employees can access
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "employee") {
    die("Access Denied! Only employees can access this page.");
}

// Log dashboard access
log_activity($conn, $_SESSION["user_id"], "view_employee_dashboard", "Accessed Employee Portal");

// Optional: Get some stats for the employee
$myLoginsToday = $conn->query("SELECT COUNT(*) as count FROM activity_logs WHERE user_id = {$_SESSION['user_id']} AND action='login' AND DATE(timestamp)=CURDATE()")->fetch_assoc()['count'];
$lastLogin = $conn->query("SELECT timestamp, ip_address FROM activity_logs WHERE user_id = {$_SESSION['user_id']} AND action='login' ORDER BY timestamp DESC LIMIT 1 OFFSET 0")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  ">
  <title>Employee Portal • <?= htmlspecialchars($_SESSION["username"]) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="h-full">

<div class="min-h-full">
  <!-- Header -->
  <header class="bg-gradient-to-r from-teal-600 to-cyan-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-6">
        <div class="flex items-center">
          <i class="fas fa-briefcase text-white text-3xl mr-4"></i>
          <div>
            <h1 class="text-2xl font-bold text-white">Employee Portal</h1>
            <p class="text-teal-100 text-sm">Welcome back, <span class="font-semibold"><?= htmlspecialchars($_SESSION["username"]) ?></span></p>
          </div>
        </div>
        <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition flex items-center shadow-md">
          <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Welcome & Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center">
          <i class="fas fa-calendar-check text-4xl text-teal-600 mr-4"></i>
          <div>
            <p class="text-sm text-gray-600">Today's Date</p>
            <p class="text-xl font-bold"><?= date("l, F j, Y") ?></p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center">
          <i class="fas fa-clock text-4xl text-blue-600 mr-4"></i>
          <div>
            <p class="text-sm text-gray-600">Current Time</p>
            <p class="text-xl font-bold"><?= date("h:i A") ?></p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center">
          <i class="fas fa-sign-in-alt text-4xl text-green-600 mr-4"></i>
          <div>
            <p class="text-sm text-gray-600">Logins Today</p>
            <p class="text-xl font-bold"><?= $myLoginsToday ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Task Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- My Profile -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-teal-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-user-circle text-6xl text-teal-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">My Profile</h3>
            <p class="text-gray-600 mt-2">View and update personal information</p>
          </div>
        </div>
      </a>

      <!-- Attendance / Clock In -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-green-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-clock text-6xl text-green-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">Clock In / Out</h3>
            <p class="text-gray-600 mt-2">Record your work hours</p>
          </div>
        </div>
      </a>

      </a>

      <!-- Leave Request -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-orange-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-plane-departure text-6xl text-orange-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">Apply for Leave</h3>
            <p class="text-gray-600 mt-2">Submit vacation or sick leave</p>
          </div>
        </div>
      </a>

      <!-- Payslip / Salary -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-purple-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-file-invoice-dollar text-6xl text-purple-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">View Payslip</h3>
            <p class="text-gray-600 mt-2">Download monthly salary slips</p>
          </div>
        </div>
      </a>

      <!-- Tasks / To-Do -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-indigo-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-tasks text-6xl text-indigo-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">My Tasks</h3>
            <p class="text-gray-600 mt-2">View assigned work and deadlines</p>
          </div>
        </div>
      </a>

      <!-- Company Announcements -->
      <a href="#" class="group">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 hover:shadow-2xl hover:border-pink-300 transition transform hover:-translate-y-2">
          <div class="text-center">
            <i class="fas fa-bullhorn text-6xl text-pink-600 mb-4 group-hover:scale-110 transition"></i>
            <h3 class="text-xl font-bold text-gray-800">Announcements</h3>
            <p class="text-gray-600 mt-2">Latest news and updates</p>
          </div>
        </div>
      </a>

    </div>

    <!-- Last Login Info -->
    <?php if ($lastLogin): ?>
    <div class="mt-12 bg-gradient-to-r from-teal-50 to-cyan-50 rounded-2xl p-6 border border-teal-200">
      <p class="text-sm text-teal-800 flex items-center">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Last Login:</strong> <?= date("M d, Y \a\t h:i A", strtotime($lastLogin['timestamp'])) ?> from IP <code class="bg-teal-100 px-2 py-1 rounded"><?= $lastLogin['ip_address'] ?></code>
      </p>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="mt-12 text-center text-sm text-gray-500">
      <i class="fas fa-shield-alt mr-1"></i>
      Your session is secure • All actions are monitored • Have a productive day!
    </div>

  </main>
</div>

</body>
</html>