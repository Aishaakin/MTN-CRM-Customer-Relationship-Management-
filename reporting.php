<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

include 'db_connection.php';

// Get all plans for the dropdown
$plans_sql = "SELECT * FROM plans ORDER BY plan_name";
$plans_result = $conn->query($plans_sql);

// Get all customers for search
$customers_sql = "SELECT customer_id, full_name, phone_number FROM customers ORDER BY full_name";
$customers_result = $conn->query($customers_sql);

// Initialize variables
$report_type = 'plan';
$selected_plan = '';
$search_customer = '';
$report_results = [];

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_type = $_POST['report_type'] ?? 'plan';
    $selected_plan = $_POST['plan'] ?? '';
    $search_customer = $_POST['search_customer'] ?? '';
    
    if ($report_type == 'plan' && $selected_plan) {
        // Get customers on specific plan
        $sql = "SELECT c.*, p.plan_name 
                FROM customers c 
                JOIN plans p ON c.plan_id = p.plan_id 
                WHERE c.plan_id = ? 
                ORDER BY c.full_name";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $selected_plan);
        $stmt->execute();
        $report_results = $stmt->get_result();
        $stmt->close();
    } 
    elseif ($report_type == 'customer' && $search_customer) {
        // Get all interactions for specific customer
        $sql = "SELECT i.*, c.full_name 
                FROM interactions i 
                JOIN customers c ON i.customer_id = c.customer_id 
                WHERE c.customer_id = ? 
                ORDER BY i.interaction_date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $search_customer);
        $stmt->execute();
        $report_results = $stmt->get_result();
        $stmt->close();
    }
}

$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Reports - MTN CRM</title>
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
                "primary": "#FF0000", /* MTN Red */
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
              borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
          },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-radio {
            -webkit-appearance: none;
            appearance: none;
            background-color: transparent;
            width: 1.25rem;
            height: 1.25rem;
            border-width: 2px;
            border-radius: 9999px;
            display: grid;
            place-content: center;
        }
        .form-radio::before {
            content: "";
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em var(--tw-bg-opacity);
        }
        .form-radio:checked::before {
            transform: scale(1);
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
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="view_customers.php">
                <span class="material-symbols-outlined">group</span>
                Customers
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="log_interaction.php">
                <span class="material-symbols-outlined">history_edu</span>
                Interactions
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg bg-primary/10 text-primary font-medium" href="reporting.php">
                <span class="material-symbols-outlined">bar_chart</span>
                Reports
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
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-foreground-light dark:text-foreground-dark">Reports</h2>
                <p class="text-muted-foreground-light dark:text-muted-foreground-dark mt-1">Generate and view various reports related to customers and interactions.</p>
            </div>

            <div class="bg-card-light dark:bg-card-dark rounded-lg p-6 space-y-8 border border-border-light dark:border-border-dark">
                <form method="post" action="">
                    <div>
                        <h3 class="text-lg font-semibold text-foreground-light dark:text-foreground-dark mb-4">Report Type</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center gap-4 rounded-lg border border-border-light dark:border-border-dark p-4 cursor-pointer hover:border-primary dark:hover:border-primary has-[:checked]:border-primary has-[:checked]:ring-2 has-[:checked]:ring-primary/20 transition-all">
                                <input class="form-radio border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark checked:bg-primary border-2 text-primary focus:ring-primary/50" 
                                       type="radio" name="report_type" value="plan" <?php echo $report_type == 'plan' ? 'checked' : ''; ?>>
                                <span class="text-sm font-medium text-foreground-light dark:text-foreground-dark">All Customers on a Specific Plan</span>
                            </label>
                            <label class="flex items-center gap-4 rounded-lg border border-border-light dark:border-border-dark p-4 cursor-pointer hover:border-primary dark:hover:border-primary has-[:checked]:border-primary has-[:checked]:ring-2 has-[:checked]:ring-primary/20 transition-all">
                                <input class="form-radio border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark checked:bg-primary border-2 text-primary focus:ring-primary/50" 
                                       type="radio" name="report_type" value="customer" <?php echo $report_type == 'customer' ? 'checked' : ''; ?>>
                                <span class="text-sm font-medium text-foreground-light dark:text-foreground-dark">All Interactions for a Specific Customer</span>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php if ($report_type == 'plan'): ?>
                            <label class="block">
                                <span class="text-sm font-medium text-foreground-light dark:text-foreground-dark mb-1 block">Select Plan</span>
                                <select class="w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary/50 transition py-2 px-3" 
                                        name="plan" required>
                                    <option value="">Choose a plan</option>
                                    <?php
                                    if ($plans_result->num_rows > 0) {
                                        while($plan = $plans_result->fetch_assoc()) {
                                            $selected = $selected_plan == $plan['plan_id'] ? 'selected' : '';
                                            echo "<option value='" . $plan['plan_id'] . "' $selected>" . 
                                                 htmlspecialchars($plan['plan_name']) . " - ₦" . 
                                                 number_format($plan['price'], 2) . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </label>
                        <?php else: ?>
                            <label class="block">
                                <span class="text-sm font-medium text-foreground-light dark:text-foreground-dark mb-1 block">Select Customer</span>
                                <select class="w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary/50 transition py-2 px-3" 
                                        name="search_customer" required>
                                    <option value="">Choose a customer</option>
                                    <?php
                                    if ($customers_result->num_rows > 0) {
                                        while($customer = $customers_result->fetch_assoc()) {
                                            $selected = $search_customer == $customer['customer_id'] ? 'selected' : '';
                                            echo "<option value='" . $customer['customer_id'] . "' $selected>" . 
                                                 htmlspecialchars($customer['full_name']) . " (" . 
                                                 htmlspecialchars($customer['phone_number']) . ")</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </label>
                        <?php endif; ?>
                    </div>

                    <div class="flex justify-start">
                        <button class="bg-primary text-white font-bold text-sm px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition-colors" type="submit">
                            Generate Report
                        </button>
                    </div>
                </form>

                <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($report_results)): ?>
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-foreground-light dark:text-foreground-dark">Report Results</h3>
                            <button class="bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark font-bold text-sm px-4 py-2 rounded-lg hover:bg-opacity-80 transition-colors flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">download</span>
                                Export Results
                            </button>
                        </div>

                        <div class="overflow-x-auto border border-border-light dark:border-border-dark rounded-lg">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-background-light dark:bg-background-dark text-xs text-foreground-light dark:text-foreground-dark uppercase tracking-wider">
                                    <tr>
                                        <?php if ($report_type == 'plan'): ?>
                                            <th class="px-6 py-3" scope="col">Customer Name</th>
                                            <th class="px-6 py-3" scope="col">Plan</th>
                                            <th class="px-6 py-3" scope="col">Status</th>
                                            <th class="px-6 py-3" scope="col">Phone Number</th>
                                        <?php else: ?>
                                            <th class="px-6 py-3" scope="col">Date</th>
                                            <th class="px-6 py-3" scope="col">Type</th>
                                            <th class="px-6 py-3" scope="col">Description</th>
                                            <th class="px-6 py-3" scope="col">Status</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody class="bg-card-light dark:bg-card-dark divide-y divide-border-light dark:divide-border-dark">
                                    <?php if ($report_type == 'plan'): ?>
                                        <?php while($row = $report_results->fetch_assoc()): ?>
                                            <tr class="hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                                                <td class="px-6 py-4 font-medium text-foreground-light dark:text-foreground-dark"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                                <td class="px-6 py-4 text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo htmlspecialchars($row['plan_name']); ?></td>
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $row['is_active'] ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'; ?>">
                                                        <?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <?php while($row = $report_results->fetch_assoc()): ?>
                                            <tr class="hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                                                <td class="px-6 py-4 text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo date('Y-m-d', strtotime($row['interaction_date'])); ?></td>
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                                        <?php echo htmlspecialchars($row['interaction_type']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-muted-foreground-light dark:text-muted-foreground-dark"><?php echo htmlspecialchars($row['description']); ?></td>
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $row['resolved'] ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300'; ?>">
                                                        <?php echo $row['resolved'] ? 'Resolved' : 'Pending'; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                    <div class="text-center py-8">
                        <p class="text-muted-foreground-light dark:text-muted-foreground-dark">No results found. Please try different search criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php $conn->close(); ?>
</body>
</html>