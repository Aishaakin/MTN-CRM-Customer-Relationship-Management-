<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

include 'db_connection.php';
$message = "";

// Get the list of plans for the dropdown
$plans_sql = "SELECT * FROM plans ORDER BY plan_name";
$plans_result = $conn->query($plans_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone_number'];
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $date_reg = $_POST['date_registered'];
    $plan_id = $_POST['plan_id'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $sql = "INSERT INTO customers (phone_number, full_name, email, date_registered, plan_id, is_active)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $phone, $name, $email, $date_reg, $plan_id, $is_active);

    if ($stmt->execute()) {
        $message = "<div class='rounded-md bg-green-50 p-4 mb-6'>
                      <div class='flex'>
                        <div class='flex-shrink-0'>
                          <svg class='h-5 w-5 text-green-400' viewBox='0 0 20 20' fill='currentColor'>
                            <path fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z' clip-rule='evenodd' />
                          </svg>
                        </div>
                        <div class='ml-3'>
                          <h3 class='text-sm font-medium text-green-800'>Customer added successfully!</h3>
                        </div>
                      </div>
                    </div>";
    } else {
        // Check if error is due to duplicate phone number
        if($conn->errno == 1062) {
            $message = "<div class='rounded-md bg-red-50 p-4 mb-6'>
                          <div class='flex'>
                            <div class='flex-shrink-0'>
                              <svg class='h-5 w-5 text-red-400' viewBox='0 0 20 20' fill='currentColor'>
                                <path fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z' clip-rule='evenodd' />
                              </svg>
                            </div>
                            <div class='ml-3'>
                              <h3 class='text-sm font-medium text-red-800'>Error: A customer with that phone number already exists.</h3>
                            </div>
                          </div>
                        </div>";
        } else {
            $message = "<div class='rounded-md bg-red-50 p-4 mb-6'>
                          <div class='flex'>
                            <div class='flex-shrink-0'>
                              <svg class='h-5 w-5 text-red-400' viewBox='0 0 20 20' fill='currentColor'>
                                <path fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z' clip-rule='evenodd' />
                              </svg>
                            </div>
                            <div class='ml-3'>
                              <h3 class='text-sm font-medium text-red-800'>Error: " . $conn->error . "</h3>
                            </div>
                          </div>
                        </div>";
        }
    }
    $stmt->close();
}

$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Add Customer - MTN CRM</title>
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
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="view_customers.php" class="inline-flex items-center text-sm text-primary hover:text-primary/80 mb-2">
                    <span class="material-symbols-outlined mr-1">arrow_back</span>
                    Back to Customers
                </a>
                <h2 class="text-3xl font-bold">Add New Customer</h2>
                <p class="text-muted-foreground-light dark:text-muted-foreground-dark mt-1">Create a new customer account in MTN CRM</p>
            </div>
        </div>

        <!-- Form Container -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-6">
                <?php echo $message; ?>

                <form method="post" action="" class="space-y-6">
                    <!-- Personal Information Section -->
                    <div>
                        <h4 class="text-lg font-semibold text-foreground-light dark:text-foreground-dark mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">person</span>
                            Personal Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="full_name">
                                    Full Name *
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">badge</span>
                                    <input type="text" name="full_name" placeholder="Customer's full name" required
                                           class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="phone_number">
                                    Phone Number *
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">phone</span>
                                    <input type="text" name="phone_number" placeholder="e.g., 08031234567" required
                                           class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="email">
                                Email Address
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">mail</span>
                                <input type="email" name="email" placeholder="customer@example.com"
                                       class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Account Information Section -->
                    <div>
                        <h4 class="text-lg font-semibold text-foreground-light dark:text-foreground-dark mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">account_circle</span>
                            Account Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="date_registered">
                                    Date Registered *
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">calendar_today</span>
                                    <input type="date" name="date_registered" value="<?php echo date('Y-m-d'); ?>" required
                                           class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="plan_id">
                                    Select Plan
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">assignment</span>
                                    <select name="plan_id" class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors appearance-none">
                                        <option value="">-- No Plan --</option>
                                        <?php
                                        if ($plans_result->num_rows > 0) {
                                            while($plan = $plans_result->fetch_assoc()) {
                                                echo "<option value='" . $plan['plan_id'] . "'>" . 
                                                     htmlspecialchars($plan['plan_name']) . " - ₦" . 
                                                     number_format($plan['price'], 2) . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">arrow_drop_down</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" checked 
                                       class="h-4 w-4 text-primary focus:ring-primary border-border-light dark:border-border-dark rounded">
                                <span class="ml-2 text-sm font-medium text-foreground-light dark:text-foreground-dark">
                                    Customer is Active
                                </span>
                            </label>
                            <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark mt-1 ml-6">
                                Active customers can receive services and interactions
                            </p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6 border-t border-border-light dark:border-border-dark">
                        <button type="submit" class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">person_add</span>
                            Add Customer
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Tips -->
            <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-blue-500 mt-0.5">info</span>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-1">Quick Tips</h4>
                        <ul class="text-sm text-blue-700 dark:text-blue-400 space-y-1">
                            <li>• Phone numbers must be unique for each customer</li>
                            <li>• Customers can be activated or deactivated at any time</li>
                            <li>• Plan assignment can be updated later if needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php $conn->close(); ?>
</body>
</html>