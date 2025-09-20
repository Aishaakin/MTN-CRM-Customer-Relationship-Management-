<?php
session_start();
// If user is already logged in, redirect to dashboard
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'db_connection.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    // Check if email exists in database
    $sql = "SELECT user_id, username, full_name FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Generate reset token (in a real system, this would be more secure)
        $reset_token = bin2hex(random_bytes(32));
        $expiry_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Store token in database (you'll need to add a reset_token column to users table)
        $update_sql = "UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE user_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssi", $reset_token, $expiry_time, $user['user_id']);
        
        if ($update_stmt->execute()) {
            // In a real system, you would send an email here
            // For this demo, we'll show the reset link on the page
            $reset_link = "http://localhost/mtn_crm/reset_password.php?token=$reset_token";
            $message = "Password reset link has been generated. <a href='$reset_link' class='text-primary underline'>Click here to reset your password</a> (Link valid for 1 hour).";
        } else {
            $error = "Error generating reset token. Please try again.";
        }
        $update_stmt->close();
    } else {
        $error = "No account found with that username/email.";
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
    <title>Forgot Password - MTN CRM</title>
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
<div class="flex min-h-screen items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8">
        <!-- Back to Login -->
        <div class="text-center">
            <a href="index.php" class="inline-flex items-center text-sm text-primary hover:text-primary/80">
                <span class="material-symbols-outlined mr-1">arrow_back</span>
                Back to Login
            </a>
        </div>

        <!-- Password Reset Card -->
        <div class="bg-card-light dark:bg-card-dark rounded-2xl shadow-xl border border-border-light dark:border-border-dark overflow-hidden">
            <!-- Header -->
            <div class="bg-primary p-6 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl backdrop-blur-sm">
                    <span class="material-symbols-outlined text-white text-3xl">lock_reset</span>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-white">Reset Password</h2>
                <p class="mt-1 text-white/90">Enter your username to receive reset instructions</p>
            </div>

            <!-- Form -->
            <div class="p-8">
                <?php if(!empty($error)): ?>
                    <div class="mb-6 p-3 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 rounded-lg">
                        <p class="text-red-700 dark:text-red-300 text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">error</span>
                            <?php echo $error; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if(!empty($message)): ?>
                    <div class="mb-6 p-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-lg">
                        <p class="text-green-700 dark:text-green-300 text-sm">
                            <?php echo $message; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <form method="post" action="" class="space-y-6">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">person</span>
                        <input class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark placeholder-muted-foreground-light dark:placeholder-muted-foreground-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors" 
                               name="email" placeholder="Enter your username" required type="text"/>
                    </div>

                    <button class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark transition-colors flex items-center justify-center gap-2" 
                            type="submit">
                        <span class="material-symbols-outlined">send</span>
                        Send Reset Link
                    </button>
                </form>

                <div class="mt-6 p-4 bg-background-light dark:bg-background-dark rounded-lg border border-border-light dark:border-border-dark">
                    <p class="text-sm text-muted-foreground-light dark:text-muted-foreground-dark text-center">
                        <span class="material-symbols-outlined text-base mr-1">info</span>
                        Enter your username to receive password reset instructions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>