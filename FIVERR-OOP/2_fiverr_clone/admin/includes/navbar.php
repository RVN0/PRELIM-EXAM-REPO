<?php require_once 'classloader.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="dashboard.php"><i class="fas fa-crown"></i> Admin Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="adminNav">
    <ul class="navbar-nav mr-auto"></ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="../client/index.php">Client</a></li>
      <li class="nav-item"><a class="nav-link" href="../client/core/handleForms.php?logoutUserBtn=1">Logout</a></li>
    </ul>
  </div>
</nav>


