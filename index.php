<?php
session_start();
// Check if user is already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'db_connection.php';

$login_error = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    // Find the user in the database
    $sql = "SELECT user_id, username, password, full_name FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $input_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $stored_hashed_password = $user['password'];

        // Verify the password
        if (password_verify($input_password, $stored_hashed_password)) {
            // Password is correct! Log the user in.
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $login_error = "Invalid username or password.";
        }
    } else {
        $login_error = "Invalid username or password.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MTN CRM - Staff Login</title>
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
                        "secondary": "#FFCC00", /* MTN Yellow */
                        "background-light": "#f6f7f8",
                        "background-dark": "#101c22",
                        "foreground-light": "#0d171b",
                        "foreground-dark": "#e1e7ea",
                        "card-light": "#ffffff",
                        "card-dark": "#1a2831",
                        "border-light": "#e7eff3",
                        "border-dark": "#2a3b47",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .login-container {
            background: linear-gradient(135deg, #FF0000 0%, #CC0000 100%);
        }
        .mtn-pattern {
            background-image: radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                              radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="flex min-h-screen flex-col">
    <!-- Header -->
    <header class="border-b border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-primary rounded-lg text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 6.253v11.494m-9-5.747h18" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-foreground-light dark:text-foreground-dark">MTN CRM</span>
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 rounded-lg hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                    <span class="material-symbols-outlined text-foreground-light dark:text-foreground-dark">brightness_4</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex flex-1 items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8">
            <!-- Login Card -->
            <div class="bg-card-light dark:bg-card-dark rounded-2xl shadow-xl border border-border-light dark:border-border-dark overflow-hidden">
                <!-- Header with MTN Branding -->
               <div class="login-container mtn-pattern p-6 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl backdrop-blur-sm">
        <span class="material-symbols-outlined text-gray-900 dark:text-gray-900 text-3xl">lock</span>
    </div>
    <h2 class="mt-4 text-2xl font-bold text-gray-900 dark:text-gray-900">Staff Login</h2>
    <p class="mt-1 text-gray-700 dark:text-gray-700">Access MTN Customer Relationship Management</p>
</div>

                <!-- Login Form -->
                <div class="p-8">
                    <?php if(!empty($login_error)): ?>
                        <div class="mb-6 p-3 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 rounded-lg">
                            <p class="text-red-700 dark:text-red-300 text-sm flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">error</span>
                                <?php echo $login_error; ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="" class="space-y-6">
                        <div class="space-y-4">
                            <!-- Username Field -->
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">person</span>
                                <input class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark placeholder-muted-foreground-light dark:placeholder-muted-foreground-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors" 
                                       id="username" name="username" placeholder="Username" required type="text"/>
                            </div>

                            <!-- Password Field -->
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">key</span>
                                <input class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark placeholder-muted-foreground-light dark:placeholder-muted-foreground-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors" 
                                       id="password" name="password" placeholder="Password" required type="password"/>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-border-light dark:border-border-dark text-primary focus:ring-primary/50" name="remember"/>
                                <span class="ml-2 text-sm text-muted-foreground-light dark:text-muted-foreground-dark">Remember me</span>
                            </label>
                            <a href="forgot_password.php" class="text-sm text-primary hover:text-primary/80 font-medium">
                                Forgot Password?
                            </a>
                        </div>

                        <button class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark transition-colors flex items-center justify-center gap-2" 
                                type="submit">
                            <span class="material-symbols-outlined">login</span>
                            Login
                        </button>
                    </form>
<br><br>

            <!-- Footer -->
            <div class="text-center">
                <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark">
                    © 2025 Aisha MTN CRM Nigeria. All rights reserved.
                </p>
                <p class="text-xs text-muted-foreground-light dark:text-muted-foreground-dark mt-1">
                    Secure Customer Relationship Management System
                </p>
            </div>
        </div>
    </main>
</div>

<script>
    // Simple dark mode toggle
    document.querySelector('button').addEventListener('click', function() {
        document.documentElement.classList.toggle('dark');
    });
</script>
</body>
</html>