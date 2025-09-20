<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

include 'db_connection.php';

$message = "";

// Get all customers for the dropdown
$customers_sql = "SELECT customer_id, full_name, phone_number FROM customers ORDER BY full_name";
$customers_result = $conn->query($customers_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $type = $_POST['interaction_type'];
    $description = $_POST['description'];
    $resolution = $_POST['resolution'];
    $resolved = isset($_POST['resolved']) ? 1 : 0;
    $current_date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO interactions (customer_id, interaction_date, interaction_type, description, resolution, resolved)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssi", $customer_id, $current_date, $type, $description, $resolution, $resolved);

    if ($stmt->execute()) {
        $message = "<div class='rounded-md bg-green-50 p-4 mb-6'>
                      <div class='flex'>
                        <div class='flex-shrink-0'>
                          <svg class='h-5 w-5 text-green-400' viewBox='0 0 20 20' fill='currentColor'>
                            <path fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z' clip-rule='evenodd' />
                          </svg>
                        </div>
                        <div class='ml-3'>
                          <h3 class='text-sm font-medium text-green-800'>Interaction logged successfully!</h3>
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
                          <h3 class='text-sm font-medium text-red-800'>Error: Could not save interaction. Please try again.</h3>
                        </div>
                      </div>
                    </div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Log Interaction - MTN CRM</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "primary": "#e33718ff", /* MTN Red */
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
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-foreground-light dark:text-foreground-dark">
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
             Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="view_customers.php">
                Customers
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg bg-primary/10 text-primary font-medium" href="log_interaction.php">
                Log Interactions
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="view_customer.php">
                View Customer
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-muted-foreground-light dark:text-muted-foreground-dark hover:bg-primary/10 dark:hover:bg-primary/20 font-medium" href="reporting.php">
                Reporting
            </a>
        </nav>
        <div class="p-4 border-t border-border-light dark:border-border-dark">
            <div class="flex items-center gap-3">
                <img alt="User Avatar" class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23FF0000'%3E%3Cpath d='M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-6.627 0-12 5.373-12 12h24c0-6.627-5.373-12-12-12z'/%3E%3C/svg%3E">
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Admin'); ?></p>
                    <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Admin</p>
                </div>
            </div>
            <div class="mt-3">
                <a href="logout.php" class="flex items-center gap-2 text-sm text-muted-foreground-light dark:text-muted-foreground-dark hover:text-primary">
                    Logout
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <div class="max-w-2xl mx-auto">
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold text-foreground-light dark:text-foreground-dark">Log Interaction</h2>
                    <p class="mt-2 text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Record a new customer service call, issue, or resolution.</p>
                </div>

                <?php echo $message; ?>

                <form method="post" action="" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="customer_id">Customer</label>
                        <select class="block w-full rounded-lg border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark shadow-sm focus:border-primary focus:ring-primary sm:text-sm text-foreground-light dark:text-foreground-dark py-3 px-4" 
                                id="customer_id" name="customer_id" required>
                            <option value="">Select Customer</option>
                            <?php
                            if ($customers_result->num_rows > 0) {
                                while($customer = $customers_result->fetch_assoc()) {
                                    echo "<option value='" . $customer['customer_id'] . "'>" . 
                                         htmlspecialchars($customer['full_name']) . " (" . 
                                         htmlspecialchars($customer['phone_number']) . ")</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="interaction_type">Interaction Type</label>
                        <select class="block w-full rounded-lg border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark shadow-sm focus:border-primary focus:ring-primary sm:text-sm text-foreground-light dark:text-foreground-dark py-3 px-4" 
                                id="interaction_type" name="interaction_type" required>
                            <option value="">Select Type</option>
                            <option value="Call">Call</option>
                            <option value="Email">Email</option>
                            <option value="Service Request">Service Request</option>
                            <option value="Complaint">Complaint</option>
                            <option value="Query">Query</option>
                            <option value="Appreciation">Appreciation</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="interaction_date">Date/Time</label>
                        <input class="block w-full rounded-lg border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark shadow-sm focus:border-primary focus:ring-primary sm:text-sm text-foreground-light dark:text-foreground-dark py-3 px-4" 
                               id="interaction_date" name="interaction_date" type="datetime-local" 
                               value="<?php echo date('Y-m-d\TH:i'); ?>" required/>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="description">Interaction Details</label>
                        <textarea class="block w-full rounded-lg border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark shadow-sm focus:border-primary focus:ring-primary sm:text-sm text-foreground-light dark:text-foreground-dark py-3 px-4" 
                                  id="description" name="description" placeholder="Describe the interaction..." 
                                  rows="4" required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-foreground-light dark:text-foreground-dark mb-2" for="resolution">Resolution</label>
                        <textarea class="block w-full rounded-lg border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark shadow-sm focus:border-primary focus:ring-primary sm:text-sm text-foreground-light dark:text-foreground-dark py-3 px-4" 
                                  id="resolution" name="resolution" placeholder="Describe the resolution..." 
                                  rows="4"></textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="resolved" name="resolved" 
                               class="h-4 w-4 text-primary focus:ring-primary border-border-light dark:border-border-dark rounded">
                        <label for="resolved" class="ml-2 block text-sm text-foreground-light dark:text-foreground-dark">
                            Mark as resolved
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <button class="inline-flex justify-center rounded-lg border border-transparent bg-primary py-3 px-6 text-sm font-medium text-white shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-colors" 
                                type="submit">
                            Save Interaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php $conn->close(); ?>
</body>
</html>