<?php require_once 'classloader.php'; ?>
<?php 
if ($userObj->isLoggedIn()) {
  if ($userObj->isFiverrAdministrator()) {
    header("Location: dashboard.php");
  } else {
    header("Location: ../client/index.php");
  }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
        background-image: url('../images/admin_bg.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
      }
    </style>
    <title>Admin Login - Fiverr Clone</title>
  </head>
  <body>
    
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 p-5">
          <div class="card shadow">
            <div class="card-header">
              <h2>Admin Login</h2>
            </div>
            <div class="card-body">
              <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                if ($_SESSION['status'] == "200") {
                  echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                          <i class='fas fa-check-circle'></i> {$_SESSION['message']}
                          <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                            <span aria-hidden='true'>&times;</span>
                          </button>
                        </div>";
                } else {
                  echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                          <i class='fas fa-exclamation-circle'></i> {$_SESSION['message']}
                          <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                            <span aria-hidden='true'>&times;</span>
                          </button>
                        </div>";
                }
              }
              unset($_SESSION['message']);
              unset($_SESSION['status']);
              ?>
              <form action="core/handleForms.php" method="POST">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" name="email" id="email" required>
                </div>
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" class="form-control" name="password" id="password" required>
                </div>
                <div class="mt-3">
                  <p>Don't have an account yet? You may <a href="register.php"> register here!</a></p>
                </div>
                <div class="mt-4">
                  <a href="../index.php" class="btn btn-outline-secondary">
                    Go Back
                  </a>
                  <button type="submit" name="loginUserBtn" class="btn btn-primary float-right">
                    Login
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      $(document).ready(function() { $('#email').focus(); });
    </script>
  </body>
  </html>


