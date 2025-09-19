<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #0077B6;">
  <a class="navbar-brand" href="index.php">Freelancer Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="index.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="your_proposals.php">Your Proposals</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="offers_from_clients.php">Offers From Clients</a>
      </li>
      <?php if (isset($_SESSION['is_fiverr_administrator']) && $_SESSION['is_fiverr_administrator']): ?>
      <li class="nav-item">
        <a class="nav-link" href="../admin/dashboard.php" style="color: #FFD700;">
          <i class="fas fa-crown"></i> Admin Dashboard
        </a>
      </li>
      <?php endif; ?>
    </ul>
    <ul class="navbar-nav">
      <?php if (!isset($_SESSION['user_id'])): ?>
      <li class="nav-item">
        <a class="nav-link" href="login.php">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../admin/login.php" style="color: #FFD700;">
          <i class="fas fa-crown"></i> Admin Login
        </a>
      </li>
      <?php else: ?>
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
      <?php endif; ?>
    </ul>
  </div>
</nav>