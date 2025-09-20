<?php
session_start();
include 'db_connection.php';

$message = "";
$error = "";
$valid_token = false;
$user_id = null;

// Check if token is provided and valid
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    $sql = "SELECT user_id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];
        $valid_token = true;
    } else {
        $error = "Invalid or expired reset token.";
    }
    $stmt->close();
} else {
    $error = "No reset token provided.";
}

// Process password reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid_token) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password and clear reset token
        $update_sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE user_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($update_stmt->execute()) {
            $message = "Password reset successfully! You can now <a href='index.php' class='text-primary underline'>login with your new password</a>.";
            $valid_token = false; // Token is now used
        } else {
            $error = "Error resetting password. Please try again.";
        }
        $update_stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Reset Password - MTN CRM</title>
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
                    <span class="material-symbols-outlined text-white text-3xl">key</span>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-white">Set New Password</h2>
                <p class="mt-1 text-white/90">Create your new password</p>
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

                <?php if($valid_token): ?>
                <form method="post" action="" class="space-y-6">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">lock</span>
                        <input class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark placeholder-muted-foreground-light dark:placeholder-muted-foreground-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors" 
                               name="new_password" placeholder="New password" required type="password" minlength="6"/>
                    </div>

                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground-light dark:text-muted-foreground-dark">lock</span>
                        <input class="w-full pl-10 pr-4 py-3 border border-border-light dark:border-border-dark rounded-lg bg-background-light dark:bg-background-dark text-foreground-light dark:text-foreground-dark placeholder-muted-foreground-light dark:placeholder-muted-foreground-dark focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors" 
                               name="confirm_password" placeholder="Confirm new password" required type="password" minlength="6"/>
                    </div>

                    <button class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark transition-colors flex items-center justify-center gap-2" 
                            type="submit">
                        <span class="material-symbols-outlined">check_circle</span>
                        Reset Password
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>