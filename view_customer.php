<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

include 'db_connection.php';

// Check for success message from save_interaction.php
if (isset($_GET['message']) && isset($_GET['type'])) {
    $alert_message = urldecode($_GET['message']);
    $alert_type = $_GET['type'];
}

// Get the customer ID from the URL
$customer_id = $_GET['id'];

// Get customer details
$cust_sql = "SELECT c.*, p.plan_name, p.price FROM customers c LEFT JOIN plans p ON c.plan_id = p.plan_id WHERE c.customer_id = ?";
$stmt = $conn->prepare($cust_sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer_result = $stmt->get_result();
$customer = $customer_result->fetch_assoc();
$stmt->close();

// Get all interactions for this customer
$interact_sql = "SELECT * FROM interactions WHERE customer_id = ? ORDER BY interaction_date DESC";
$stmt = $conn->prepare($interact_sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$interactions_result = $stmt->get_result();

// Get interaction statistics
$stats_sql = "SELECT 
    COUNT(*) as total_interactions,
    SUM(resolved = 1) as resolved_interactions,
    SUM(resolved = 0) as pending_interactions
    FROM interactions WHERE customer_id = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $customer_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();
$stats_stmt->close();

$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $customer ? htmlspecialchars($customer['full_name']) : 'Customer'; ?> - MTN CRM</title>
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
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="view_customers.php" class="inline-flex items-center text-sm text-primary hover:text-primary/80 mb-2">
                    <span class="material-symbols-outlined mr-1">arrow_back</span>
                    Back to Customers
                </a>
                <h2 class="text-3xl font-bold">Customer Details</h2>
            </div>
            <div class="flex gap-3">
                <a href="log_interaction.php?customer_id=<?php echo $customer_id; ?>" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 font-semibold hover:bg-opacity-90 transition-colors">
                    <span class="material-symbols-outlined">add</span>
                    Log Interaction
                </a>
            </div>
        </div>

        <!-- Success/Error Message Display -->
        <?php if (isset($alert_message) && isset($alert_type)): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $alert_type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'; ?>">
                <div class="flex items-center">
                    <span class="material-symbols-outlined mr-3">
                        <?php echo $alert_type === 'success' ? 'check_circle' : 'error'; ?>
                    </span>
                    <div>
                        <p class="font-medium">
                            <?php echo $alert_type === 'success' ? 'Success!' : 'Error!'; ?>
                        </p>
                        <p class="text-sm mt-1"><?php echo htmlspecialchars($alert_message); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($customer): ?>
        <!-- Customer Profile -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Customer Card -->
            <div class="lg:col-span-2 bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-3xl">person</span>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold"><?php echo htmlspecialchars($customer['full_name']); ?></h3>
                        <p class="text-muted-foreground-light dark:text-muted-foreground-dark">Customer ID: <?php echo $customer['customer_id']; ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-semibold text-muted-foreground-light dark:text-muted-foreground-dark mb-2">CONTACT INFORMATION</h4>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-muted-foreground-light dark:text-muted-foreground-dark">phone</span>
                                <span class="font-medium"><?php echo htmlspecialchars($customer['phone_number']); ?></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-muted-foreground-light dark:text-muted-foreground-dark">mail</span>
                                <span class="font-medium"><?php echo htmlspecialchars($customer['email'] ?: 'No email'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-muted-foreground-light dark:text-muted-foreground-dark mb-2">ACCOUNT DETAILS</h4>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-muted-foreground-light dark:text-muted-foreground-dark">assignment</span>
                                <span class="font-medium"><?php echo htmlspecialchars($customer['plan_name'] ?: 'No Plan'); ?></span>
                                <?php if ($customer['price']): ?>
                                    <span class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">(₦<?php echo number_format($customer['price'], 2); ?>)</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-muted-foreground-light dark:text-muted-foreground-dark">calendar_today</span>
                                <span class="font-medium">Joined: <?php echo date('M j, Y', strtotime($customer['date_registered'])); ?></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-muted-foreground-light dark:text-muted-foreground-dark">status</span>
                                <span class="px-3 py-1 text-xs rounded-full <?php echo $customer['is_active'] ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'; ?>">
                                    <?php echo $customer['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interaction Stats -->
            <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-6">
                <h4 class="text-lg font-semibold mb-4">Interaction Statistics</h4>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Total Interactions</p>
                        <p class="text-2xl font-bold"><?php echo $stats['total_interactions']; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Resolved</p>
                        <p class="text-2xl font-bold text-green-600"><?php echo $stats['resolved_interactions']; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Pending</p>
                        <p class="text-2xl font-bold text-orange-600"><?php echo $stats['pending_interactions']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Log Interaction Form -->
        <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-6 mb-8">
            <h4 class="text-lg font-semibold mb-4">Quick Log Interaction</h4>
            <form method="post" action="save_interaction.php" class="space-y-4">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2">Interaction Type</label>
                        <select name="interaction_type" class="w-full border border-border-light dark:border-border-dark rounded-lg px-3 py-2 bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20" required>
                            <option value="">Select Type</option>
                            <option value="Complaint">Complaint</option>
                            <option value="Query">Query</option>
                            <option value="Request">Request</option>
                            <option value="Appreciation">Appreciation</option>
                            <option value="Call">Call</option>
                            <option value="Email">Email</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center">
                            <input type="checkbox" name="resolved" class="rounded border-border-light dark:border-border-dark text-primary focus:ring-primary/50">
                            <span class="ml-2 text-sm text-foreground-light dark:text-foreground-dark">Mark as resolved</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2">Description</label>
                    <textarea name="description" rows="3" placeholder="Details of the interaction..." class="w-full border border-border-light dark:border-border-dark rounded-lg px-3 py-2 bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20" required></textarea>
                </div>

                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-colors">
                    Save Interaction
                </button>
            </form>
        </div>

        <!-- Interaction History -->
        <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark overflow-hidden">
            <div class="p-6 border-b border-border-light dark:border-border-dark flex justify-between items-center">
                <h4 class="text-lg font-semibold">Interaction History</h4>
                <span class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">
                    <?php echo $interactions_result->num_rows; ?> interactions
                </span>
            </div>
            
            <?php if ($interactions_result->num_rows > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-background-light dark:bg-background-dark">
                        <tr>
                            <th class="p-4 font-semibold text-sm uppercase">Date & Time</th>
                            <th class="p-4 font-semibold text-sm uppercase">Type</th>
                            <th class="p-4 font-semibold text-sm uppercase">Description</th>
                            <th class="p-4 font-semibold text-sm uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light dark:divide-border-dark">
                        <?php while($interaction = $interactions_result->fetch_assoc()): ?>
                        <tr class="hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-medium"><?php echo date('M j, Y', strtotime($interaction['interaction_date'])); ?></p>
                                <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo date('g:i A', strtotime($interaction['interaction_date'])); ?></p>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">
                                    <?php echo htmlspecialchars($interaction['interaction_type']); ?>
                                </span>
                            </td>
                            <td class="p-4 text-muted-foreground-light dark:text-muted-foreground-dark">
                                <?php echo htmlspecialchars($interaction['description']); ?>
                                <?php if (!empty($interaction['resolution'])): ?>
                                    <div class="mt-2 p-2 bg-green-50 dark:bg-green-900/20 rounded">
                                        <p class="text-sm text-green-700 dark:text-green-300">
                                            <strong>Resolution:</strong> <?php echo htmlspecialchars($interaction['resolution']); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 text-xs rounded-full <?php echo $interaction['resolved'] ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300'; ?>">
                                    <?php echo $interaction['resolved'] ? 'Resolved' : 'Pending'; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="p-8 text-center text-muted-foreground-light dark:text-muted-foreground-dark">
                <span class="material-symbols-outlined text-4xl mb-4">history_edu</span>
                <p class="text-lg font-medium">No interactions yet</p>
                <p class="text-sm">Log the first interaction using the form above</p>
            </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <!-- Customer Not Found -->
        <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-8 text-center">
            <span class="material-symbols-outlined text-4xl text-red-500 mb-4">error</span>
            <h3 class="text-xl font-semibold mb-2">Customer Not Found</h3>
            <p class="text-muted-foreground-light dark:text-muted-foreground-dark mb-4">The customer you're looking for doesn't exist or has been removed.</p>
            <a href="view_customers.php" class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-colors inline-flex items-center gap-2">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Customers
            </a>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php $conn->close(); ?>
</body>
</html>