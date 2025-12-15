<?php
session_start();
include "config.php";

// Restrict access to managers only
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "manager") {
    die("Access Denied! Only managers can access this page.");
}

// Log that manager opened the dashboard
log_activity($conn, $_SESSION["user_id"], "view_manager_dashboard", "Accessed Manager Security Dashboard");

// Quick stats for dashboard
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$todayLogins = $conn->query("SELECT COUNT(*) as count FROM activity_logs WHERE action='login' AND DATE(timestamp)=CURDATE()")->fetch_assoc()['count'];
$recentLogs = $conn->query("SELECT al.*, u.username FROM activity_logs al JOIN users u ON u.id=al.user_id ORDER BY al.timestamp DESC LIMIT 7");
$suspiciousIPs = $conn->query("SELECT ip_address, COUNT(*) as attempts FROM activity_logs WHERE action='login' AND timestamp > NOW() - INTERVAL 1 HOUR GROUP BY ip_address HAVING attempts > 10 LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manager Security Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="h-full">

<div class="min-h-full">
  <!-- Top Navigation -->
  <header class="bg-gradient-to-r from-indigo-700 to-purple-800 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-5">
        <div class="flex items-center">
          <i class="fas fa-shield-alt text-white text-3xl mr-4"></i>
          <div>
            <h1 class="text-2xl font-bold text-white">Manager Security Dashboard</h1>
            <p class="text-indigo-200 text-sm">Real-time monitoring & threat detection center</p>
          </div>
        </div>
        <div class="flex items-center space-x-6">
          <div class="text-right">
            <p class="text-white font-medium"><?= htmlspecialchars($_SESSION["username"]) ?></p>
            <p class="text-indigo-200 text-xs">Role: Manager</p>
          </div>
          <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl font-medium transition flex items-center">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Dashboard -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Total Users</p>
            <p class="text-3xl font-bold text-gray-900 mt-2"><?= $totalUsers ?></p>
          </div>
          <i class="fas fa-users text-4xl text-indigo-600 opacity-20"></i>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Logins Today</p>
            <p class="text-3xl font-bold text-green-600 mt-2"><?= $todayLogins ?></p>
          </div>
          <i class="fas fa-sign-in-alt text-4xl text-green-600 opacity-20"></i>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Active Sessions</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">
              <?= $active = $conn->query("SELECT COUNT(DISTINCT user_id) as active FROM activity_logs WHERE timestamp > NOW() - INTERVAL 30 MINUTE")->fetch_assoc()['active']; echo $active; ?>
            </p>
          </div>
          <i class="fas fa-circle text-4xl text-blue-600 opacity-20"></i>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Suspicious IPs (1h)</p>
            <p class="text-3xl font-bold text-red-600 mt-2"><?= $suspiciousIPs->num_rows ?></p>
          </div>
          <i class="fas fa-skull-crossbones text-4xl text-red-600 opacity-20"></i>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Quick Actions -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
          <h3 class="text-lg font-semibold text-gray-900 mb-5 flex items-center">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i> Quick Actions
          </h3>
          <div class="space-y-3">
            <a href="register.php" class="block w-full text-left px-5 py-4 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition flex items-center">
              <i class="fas fa-user-plus text-indigo-600 mr-3"></i>
              <span class="font-medium">Register New User</span>
            </a>
            <a href="view_logs.php" class="block w-full text-left px-5 py-4 bg-purple-50 hover:bg-purple-100 rounded-xl transition flex items-center">
              <i class="fas fa-history text-purple-600 mr-3"></i>
              <span class="font-medium">View Full Activity Logs</span>
            </a>
            <a href="#" class="block w-full text-left px-5 py-4 bg-red-50 hover:bg-red-100 rounded-xl transition flex items-center">
              <i class="fas fa-ban text-red-600 mr-3"></i>
              <span class="font-medium">Block IP Address</span>
            </a>
            <a href="#" class="block w-full text-left px-5 py-4 bg-orange-50 hover:bg-orange-100 rounded-xl transition flex items-center">
              <i class="fas fa-bell text-orange-600 mr-3"></i>
              <span class="font-medium">Security Alerts</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
          <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600">
            <h3 class="text-lg font-semibold text-white flex items-center">
              <i class="fas fa-stream mr-2"></i> Recent Activity (Last 7)
            </h3>
          </div>
          <div class="divide-y divide-gray-200">
            <?php while ($log = $recentLogs->fetch_assoc()): ?>
              <div class="px-6 py-4 hover:bg-gray-50 transition">
                <div class="flex items-center justify-between">
                  <div class="flex items-center">
                    <div class="flex-shrink-0">
                      <?php if ($log['action'] == 'login'): ?>
                        <i class="fas fa-sign-in-alt text-green-500"></i>
                      <?php else: ?>
                        <i class="fas fa-cog text-gray-500"></i>
                      <?php endif; ?>
                    </div>
                    <div class="ml-4">
                      <p class="text-sm font-medium text-gray-900">
                        <span class="text-indigo-600"><?= htmlspecialchars($log['username']) ?></span>
                        <?= $log['action'] == 'login' ? 'logged in' : ucfirst($log['action']) ?>
                      </p>
                      <p class="text-xs text-gray-500"><?= htmlspecialchars($log['details']) ?></p>
                    </div>
                  </div>
                  <div class="text-xs text-gray-500">
                    <?= date("H:i", strtotime($log['timestamp'])) ?>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>

    </div>

    <!-- Footer -->
    <div class="mt-12 text-center text-sm text-gray-500">
      <i class="fas fa-lock mr-1"></i>
      Secured Manager Dashboard • All actions are logged • © 2025 Your Company
    </div>
  </main>
</div>

</body>
</html>