<?php
session_start();

// Check if user confirmed logout
if (isset($_POST['confirm_logout']) && $_POST['confirm_logout'] === 'yes') {
    // Unset all of the session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: index.php");
    exit();
}

// If user cancels, redirect back to dashboard
if (isset($_POST['cancel_logout'])) {
    header("Location: dashboard.php");
    exit();
}

$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Logout Confirmation - MTN CRM</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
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
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-6 bg-card-light dark:bg-card-dark rounded-lg shadow-lg m-4 text-center border border-border-light dark:border-border-dark">
        <div class="flex justify-center">
            <div class="p-3 bg-primary/10 dark:bg-primary/20 rounded-full">
                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
        </div>
        
        <h2 class="text-2xl font-bold text-foreground-light dark:text-foreground-dark">Confirm Logout</h2>
        <p class="text-muted-foreground-light dark:text-muted-foreground-dark">
            Are you sure you want to log out of MTN CRM, <?php echo htmlspecialchars($full_name); ?>?
        </p>
        
        <form method="post" action="" class="flex flex-col sm:flex-row gap-4">
            <button type="submit" name="confirm_logout" value="yes" 
                    class="flex-1 px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary dark:focus:ring-offset-background-dark transition-colors">
                Yes, Logout
            </button>
            <button type="submit" name="cancel_logout" value="cancel" 
                    class="flex-1 px-4 py-2 text-sm font-medium text-foreground-light dark:text-foreground-dark bg-background-light dark:bg-background-dark rounded-lg hover:bg-opacity-80 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 dark:focus:ring-offset-background-dark transition-colors">
                Cancel
            </button>
        </form>
    </div>
</div>
</body>
</html>