<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

include 'db_connection.php';

$message = "";
$message_type = ""; // show a message based on if an error occur or it successful or a warning 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and validate form data
    $customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
    $interaction_type = trim($_POST['interaction_type']);
    $description = trim($_POST['description']);
    $resolution = isset($_POST['resolution']) ? trim($_POST['resolution']) : '';
    $resolved = isset($_POST['resolved']) ? 1 : 0;
    $current_date = date('Y-m-d H:i:s');

    // Validation of inputed customer
    $errors = [];
    
    if ($customer_id <= 0) {
        $errors[] = "Invalid customer";
    }
    
    if (empty($interaction_type)) {
        $errors[] = "Interaction type is required";
    }
    
    if (empty($description)) {
        $errors[] = "Description is required";
    }
    
    // Check if customer exists from the database
    $check_sql = "SELECT customer_id, full_name FROM customers WHERE customer_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $customer_id);
    $check_stmt->execute();
    $customer_result = $check_stmt->get_result();
    
    if ($customer_result->num_rows === 0) {
        $errors[] = "Customer not found";
    } else {
        $customer = $customer_result->fetch_assoc();
    }
    $check_stmt->close();

    if (empty($errors)) {
        // Prepare the SQL statement
        $sql = "INSERT INTO interactions (customer_id, interaction_date, interaction_type, description, resolution, resolved) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssi", $customer_id, $current_date, $interaction_type, $description, $resolution, $resolved);
        
        if ($stmt->execute()) {
            $message = "Interaction logged successfully for " . htmlspecialchars($customer['full_name']);
            $message_type = "success";
            
            // Clear form data
            $_POST = array();
            
            // Redirect back to customer page after successful save
            header("Location: view_customer.php?id=" . $customer_id . "&message=" . urlencode($message) . "&type=success");
            exit();
            
        } else {
            $message = "Error: Could not save interaction. Please try again. " . $conn->error;
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = implode("<br>", $errors);
        $message_type = "error";
    }
} else {
    // If not POST request, redirect to customers page
    header("Location: view_customers.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Save Interaction - MTN CRM</title>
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
    <!-- sidebar of save interaction-->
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
                    <p class="font-semibold"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Admin'); ?></p>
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
        <div class="max-w-2xl mx-auto">
            <!-- header of the save_interaction -->
            <div class="mb-8">
                <a href="view_customer.php?id=<?php echo $customer_id; ?>" class="inline-flex items-center text-sm text-primary hover:text-primary/80 mb-2">
                    <span class="material-symbols-outlined mr-1">arrow_back</span>
                    Back to Customer
                </a>
                <h2 class="text-3xl font-bold">Save Interaction</h2>
                <p class="text-muted-foreground-light dark:text-muted-foreground-dark mt-1">
                    Processing your interaction...
                </p>
            </div>

            <!-- display message -->
            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'; ?>">
                    <div class="flex items-center">
                        <span class="material-symbols-outlined mr-3">
                            <?php echo $message_type === 'success' ? 'check_circle' : 'error'; ?>
                        </span>
                        <div>
                            <p class="font-medium">
                                <?php echo $message_type === 'success' ? 'Success!' : 'Error!'; ?>
                            </p>
                            <p class="text-sm mt-1"><?php echo $message; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- loading and redirect massage -->
            <div class="bg-card-light dark:bg-card-dark rounded-lg shadow-sm border border-border-light dark:border-border-dark p-8 text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary mx-auto mb-4"></div>
                <h3 class="text-lg font-semibold mb-2">Processing Interaction</h3>
                <p class="text-muted-foreground-light dark:text-muted-foreground-dark mb-4">
                    <?php echo $message_type === 'success' ? 'Interaction saved successfully! Redirecting...' : 'Please wait while we process your request...'; ?>
                </p>
                
                <?php if ($message_type === 'error'): ?>
                    <div class="mt-6">
                        <a href="view_customer.php?id=<?php echo $customer_id; ?>" class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-colors inline-flex items-center gap-2">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Go Back
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- script for auto redirect -->
            <?php if ($message_type === 'success'): ?>
            <script>
                setTimeout(function() {
                    window.location.href = 'view_customer.php?id=<?php echo $customer_id; ?>';
                }, 2000);
            </script>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>