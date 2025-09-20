<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

include 'db_connection.php';

// Get statistics for the header
$total_customers = 0;
$active_customers = 0;

$stats_sql = "SELECT 
    COUNT(*) as total,
    SUM(is_active = 1) as active
    FROM customers";
$stats_result = $conn->query($stats_sql);
if ($stats_result->num_rows > 0) {
    $stats = $stats_result->fetch_assoc();
    $total_customers = $stats['total'];
    $active_customers = $stats['active'];
}

// Get all customers
$sql = "SELECT c.customer_id, c.phone_number, c.full_name, c.email, p.plan_name, c.is_active, c.date_registered
        FROM customers c
        LEFT JOIN plans p ON c.plan_id = p.plan_id
        ORDER BY c.customer_id DESC";
$result = $conn->query($sql);

$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Customers - MTN CRM</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "primary": "#FF0000",
                "background-light": "#f6f7f8",
                "background-dark": "#101c22",
                "foreground-light": "#0d171b",
                "foreground-dark": "#e1e7ea",
                "card-light": "#ffffff",
                "card-dark": "#1a2831",
                "border-light": "#e7eff3",
                "border-dark": "#2a3b47",
                "muted-foreground-light": "#64748b",
                "muted-foreground-dark": "#94a3b8",
              },
              fontFamily: {
                "display": ["Inter"]
              },
              borderRadius: {"DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px"},
            },
          },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-card-light dark:bg-card-dark border-r border-border-light dark:border-border-dark flex flex-col">
        <div class="p-6 flex items-center gap-3">
            <div class="p-2 bg-primary rounded-lg text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 6.253v11.494m-9-5.747h18" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <h1 class="text-xl font-bold">MTN CRM</h1>
        </div>
        <nav class="flex-1 px-4 py-2">
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="dashboard.php">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg bg-primary/10 text-primary font-medium" href="view_customers.php">
                <span class="material-symbols-outlined">group</span>
                Customers
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="#">
                <span class="material-symbols-outlined">assignment</span>
                Plan Management
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="log_interaction.php">
                <span class="material-symbols-outlined">history_edu</span>
                Log Interaction
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="reporting.php">
                <span class="material-symbols-outlined">bar_chart</span>
                Reporting
            </a>
        </nav>
        <div class="p-4 border-t border-border-light dark:border-border-dark">
            <div class="flex items-center gap-3">
                <img alt="User Avatar" class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23FF0000'%3E%3Cpath d='M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-6.627 0-12 5.373-12 12h24c0-6.627-5.373-12-12-12z'/%3E%3C/svg%3E">
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($full_name); ?></p>
                    <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Admin</p>
                </div>
            </div>
            <div class="mt-3">
                <a href="logout.php" class="flex items-center gap-2 text-sm text-muted-foreground-light dark:text-muted-foreground-dark hover:text-primary">
                    <span class="material-symbols-outlined text-base">logout</span>
                    Logout
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <header class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold">Customer Management</h2>
                <p class="text-muted-foreground-light dark:text-muted-foreground-dark mt-1">Manage all MTN customers and their information</p>
            </div>
            <a href="add_customer.php" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 font-semibold hover:bg-opacity-90 transition-colors">
                <span class="material-symbols-outlined">add</span>
                Add New Customer
            </a>
        </header>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-card-light dark:bg-card-dark p-6 rounded-lg shadow-sm border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-muted-foreground-light dark:text-muted-foreground-dark text-sm font-medium mb-2">Total Customers</p>
                        <p class="text-3xl font-bold"><?php echo $total_customers; ?></p>
                    </div>
                    <span class="material-symbols-outlined text-primary">group</span>
                </div>
            </div>
            <div class="bg-card-light dark:bg-card-dark p-6 rounded-lg shadow-sm border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-muted-foreground-light dark:text-muted-foreground-dark text-sm font-medium mb-2">Active Customers</p>
                        <p class="text-3xl font-bold"><?php echo $active_customers; ?></p>
                    </div>
                    <span class="material-symbols-outlined text-green-500">check_circle</span>
                </div>
            </div>
            <div class="bg-card-light dark:bg-card-dark p-6 rounded-lg shadow-sm border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-muted-foreground-light dark:text-muted-foreground-dark text-sm font-medium mb-2">Inactive Customers</p>
                        <p class="text-3xl font-bold"><?php echo $total_customers - $active_customers; ?></p>
                    </div>
                    <span class="material-symbols-outlined text-red-500">cancel</span>
                </div>
            </div>
        </div>

        <!-- Customers Table -->
        <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm overflow-hidden border border-border-light dark:border-border-dark">
            <div class="p-6 border-b border-border-light dark:border-border-dark flex justify-between items-center">
                <h3 class="text-xl font-bold">All Customers</h3>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">search</span>
                    <input type="text" placeholder="Search customers..." class="pl-10 pr-4 py-2 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-background-light dark:bg-background-dark">
                        <tr>
                            <th class="p-4 font-semibold text-sm uppercase">Customer</th>
                            <th class="p-4 font-semibold text-sm uppercase">Contact</th>
                            <th class="p-4 font-semibold text-sm uppercase">Plan</th>
                            <th class="p-4 font-semibold text-sm uppercase">Status</th>
                            <th class="p-4 font-semibold text-sm uppercase">Registered</th>
                            <th class="p-4 font-semibold text-sm uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light dark:divide-border-dark">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                                <span class="material-symbols-outlined text-primary">person</span>
                                            </div>
                                            <div>
                                                <p class="font-medium"><?php echo htmlspecialchars($row['full_name']); ?></p>
                                                <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">ID: <?php echo $row['customer_id']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-medium"><?php echo htmlspecialchars($row['phone_number']); ?></p>
                                        <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo htmlspecialchars($row['email']); ?></p>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">
                                            <?php echo htmlspecialchars($row['plan_name'] ?: 'No Plan'); ?>
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 text-xs rounded-full <?php echo $row['is_active'] ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'; ?>">
                                            <?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-muted-foreground-light dark:text-muted-foreground-dark">
                                        <?php echo date('M j, Y', strtotime($row['date_registered'])); ?>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <a href="view_customer.php?id=<?php echo $row['customer_id']; ?>" class="p-2 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-800/50 transition-colors" title="View Details">
                                                <span class="material-symbols-outlined text-base">visibility</span>
                                            </a>
                                            <a href="log_interaction.php?customer_id=<?php echo $row['customer_id']; ?>" class="p-2 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-800/50 transition-colors" title="Log Interaction">
                                                <span class="material-symbols-outlined text-base">history_edu</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-muted-foreground-light dark:text-muted-foreground-dark">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="material-symbols-outlined text-4xl mb-4">group_off</span>
                                        <p class="text-lg font-medium mb-2">No customers found</p>
                                        <p class="text-sm">Get started by adding your first customer</p>
                                        <a href="add_customer.php" class="mt-4 bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-opacity-90 transition-colors">
                                            Add New Customer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php $conn->close(); ?>
</body>
</html>