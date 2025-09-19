<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}
if (!$userObj->isFiverrAdministrator()) {
  header("Location: ../client/index.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Admin Dashboard</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container py-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0"><i class="fas fa-crown"></i> Admin Dashboard</h1>
        <div class="text-muted small">Manage categories and subcategories</div>
      </div>

      <?php  
      if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
        if ($_SESSION['status'] !== "200") {
          echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>" .
               htmlspecialchars($_SESSION['message']) .
               "<button type='button' class='close' data-dismiss='alert' aria-label='Close'>" .
               "<span aria-hidden='true'>&times;</span></button></div>";
        }
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      }
      ?>

      <div class="row">
        <div class="col-lg-6 col-md-12 mb-3">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-tags"></i> Categories</h5>
              <form action="core/handleForms.php" method="POST" class="mb-3">
                <div class="form-row">
                  <div class="col-8">
                    <input class="form-control form-control-sm" type="text" name="category_name" placeholder="New Category" required>
                  </div>
                  <div class="col-4">
                    <button class="btn btn-primary btn-sm btn-block" name="addCategoryBtn">Add</button>
                  </div>
                </div>
              </form>
              <div class="table-responsive" style="max-height: 300px;">
                <table class="table table-sm table-striped">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Description</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $categories = $categoryObj->getCategories();
                    foreach ($categories as $category) { 
                    ?>
                    <tr>
                      <td><?php echo htmlspecialchars($category['category_name']); ?></td>
                      <td class="text-muted small"><?php echo htmlspecialchars($category['category_description']); ?></td>
                      <td>
                        <a href="core/handleForms.php?deleteCategory=<?php echo $category['category_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category and its subcategories?');">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-12 mb-3">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-list"></i> Subcategories</h5>
              <form action="core/handleForms.php" method="POST" class="mb-3">
                <div class="form-group">
                  <label for="sc_category_id">Parent Category</label>
                  <select class="form-control form-control-sm" id="sc_category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php 
                    $categories = $categoryObj->getCategories();
                    foreach ($categories as $category) { 
                    ?>
                      <option value="<?php echo $category['category_id']; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="sc_name">Subcategory Name</label>
                  <input type="text" class="form-control form-control-sm" id="sc_name" name="subcategory_name" placeholder="e.g. Web Scraping" required>
                </div>             
                <button class="btn btn-primary btn-sm" name="addSubcategoryBtn" type="submit">Add Subcategory</button>

              <h6 class="mt-3">Existing Subcategories</h6>
              <div class="table-responsive" style="max-height: 300px;">
                <table class="table table-sm table-striped">
                  <thead>
                    <tr>
                      <th>Category</th>
                      <th>Subcategory</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $subcategories = $subcategoryObj->getSubcategories();
                    foreach ($subcategories as $subcategory) { 
                    ?>
                      <tr>
                        <td><?php echo htmlspecialchars($subcategory['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($subcategory['subcategory_name']); ?></td>
                        <td>
                          <a class="btn btn-sm btn-danger"
                             href="core/handleForms.php?deleteSubcategory=<?php echo $subcategory['subcategory_id']; ?>"
                             onclick="return confirm('Delete this subcategory?');">
                            <i class="fas fa-trash"></i>
                          </a>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
  </html>
