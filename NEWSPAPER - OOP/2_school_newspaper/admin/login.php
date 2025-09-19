<?php require_once 'classloader.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                green: '#355E3B',
                blue: '#6CCFF6',
                orange: '#FF8C42'
              }
            }
          }
        }
      }
    </script>
    <title>Admin Login</title>
  </head>
  <body class="min-h-screen flex items-center justify-center px-4" style="background-image: url('https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1074&auto=format&fit=crop'); background-size: cover; background-position: center;">
    <div class="w-full max-w-xl">
      <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-extrabold text-brand-green text-center mb-6">Welcome to Admin Panel</h2>
        <form action="core/handleForms.php" method="POST" class="grid gap-4">
          <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            if ($_SESSION['status'] == "200") {
              echo "<div class='text-green-600 font-semibold text-center'>{$_SESSION['message']}</div>";
            } else {
              echo "<div class='text-red-600 font-semibold text-center'>{$_SESSION['message']}</div>"; 
            }
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
          ?>
          <label class="text-sm font-medium text-gray-700">Email</label>
          <input type="email" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="email" required>
          <label class="text-sm font-medium text-gray-700 mt-2">Password</label>
          <input type="password" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="password" required>
          <button type="submit" class="inline-block px-5 py-3 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition mt-4" name="loginUserBtn">Login</button>
          <p class="text-sm text-gray-600">Don't have an account yet? <a class="text-brand-orange font-semibold" href="register.php">Register here</a></p>
          <a href="../index.php" class="justify-self-start inline-block px-3 py-1.5 text-sm bg-gray-700 text-white rounded-md hover:bg-gray-800 transition">Back to Home</a>
        </form>
      </div>
    </div>
  </body>
</html>