<?php
session_start();
include "config.php";

// Security: Only managers can view logs
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "manager") {
    die("Access Denied! Only managers can view activity logs.");
}

// Fetch logs with username
$logs = $conn->query("SELECT activity_logs.*, users.username 
                      FROM activity_logs 
                      JOIN users ON users.id = activity_logs.user_id 
                      ORDER BY activity_logs.timestamp DESC");
?>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Activity Logs • Manager Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="h-full">

  <div class="min-h-full bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex justify-between items-center">
          <h1 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fas fa-history mr-3 text-indigo-600"></i>
            Activity Logs
          </h1>
          <div class="text-sm text-gray-500">
            Welcome, <span class="font-medium text-indigo-600"><?= htmlspecialchars($_SESSION["username"]) ?></span> (Manager)
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">

        <!-- Table Card Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600">
          <h2 class="text-xl font-semibold text-white flex items-center">
            <i class="fas fa-list-alt mr-2"></i>
            System Activity History
          </h2>
          <p class="text-indigo-100 text-sm mt-1">
            All user actions recorded in real-time
          </p>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Device / Browser</th>
                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php if ($logs->num_rows > 0): ?>
                <?php while ($row = $logs->fetch_assoc()): ?>
                  <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <?= $row["id"] ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                        <i class="fas fa-user mr-1"></i>
                        <?= htmlspecialchars($row["username"]) ?>
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <?php if ($row["action"] == "login"): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                          <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </span>
                      <?php elseif ($row["action"] == "logout"): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                          <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </span>
                      <?php else: ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                          <?= ucfirst(htmlspecialchars($row["action"])) ?>
                        </span>
                      <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                      <?= htmlspecialchars($row["details"]) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                      <?= htmlspecialchars($row["ip_address"]) ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 hidden sm:table-cell max-w-sm truncate">
                      <?= htmlspecialchars(substr($row["user_agent"], 0, 60)) ?>...
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <div class="flex items-center text-xs">
                        <i class="fas fa-clock mr-1 text-gray-400"></i>
                        <?= date("M d, Y H:i", strtotime($row["timestamp"])) ?>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                    <p>No activity logs found.</p>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <p class="text-xs text-gray-500 text-center">
            Secured audit trail • Only visible to managers
          </p>
        </div>
      </div>
    </main>
  </div>

</body>
</html>