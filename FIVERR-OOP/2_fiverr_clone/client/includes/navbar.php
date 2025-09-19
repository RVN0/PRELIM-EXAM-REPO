<?php require_once __DIR__ . '/../classloader.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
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

<?php $navCategories = $categoryObj->getCategories(); ?>
<div class="bg-light border-top">
  <div class="container py-2">
    <div class="d-flex flex-wrap">
      <?php foreach ($navCategories as $navCategory): ?>
        <div class="dropdown mr-2 mb-2">
          <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="c_<?php echo $navCategory['category_id']; ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo htmlspecialchars($navCategory['category_name']); ?>
          </button>
          <div class="dropdown-menu" aria-labelledby="c_<?php echo $navCategory['category_id']; ?>">
            <?php $navSubs = $subcategoryObj->getSubcategories(null, $navCategory['category_id']); ?>
            <?php if (!$navSubs || count($navSubs) === 0): ?>
              <span class="dropdown-item text-muted">No subcategories</span>
            <?php else: ?>
              <?php foreach ($navSubs as $navSub): ?>
                <a class="dropdown-item" href="index.php?subcategory_id=<?php echo (int)$navSub['subcategory_id']; ?>">
                  <?php echo htmlspecialchars($navSub['subcategory_name']); ?>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

