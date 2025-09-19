<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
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
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  </head>
  <body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
    <?php include 'includes/navbar.php'; ?>
    <main class="container mx-auto px-6 py-10 max-w-6xl">
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Manage Categories</h1>
      
      <!-- Add Category Form -->
      <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Add New Category</h2>
        <form id="addCategoryForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <input type="text" name="name" placeholder="Category Name" class="rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" required>
          <input type="text" name="description" placeholder="Description (Optional)" class="rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <input type="color" name="color" value="#6CCFF6" class="rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <button type="submit" class="px-4 py-2 bg-brand-green text-white rounded-md hover:bg-green-700 transition">Add Category</button>
        </form>
      </div>

      <!-- Categories List -->
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Existing Categories</h2>
        <?php $categories = $categoryObj->getCategoriesWithCounts(); ?>
        
        <?php if (empty($categories)) { ?>
          <div class="text-center py-8">
            <div class="text-gray-400 text-4xl mb-2">📂</div>
            <p class="text-gray-500">No categories found. Add your first category above.</p>
          </div>
        <?php } else { ?>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($categories as $category) { ?>
              <div class="border rounded-lg p-4 hover:shadow-md transition categoryCard" data-category-id="<?php echo $category['category_id']; ?>">
                <div class="flex items-center justify-between mb-2">
                  <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-full" style="background-color: <?php echo htmlspecialchars($category['color']); ?>"></div>
                    <h3 class="font-semibold text-gray-900"><?php echo htmlspecialchars($category['name']); ?></h3>
                  </div>
                  <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                    <?php echo $category['article_count']; ?> articles
                  </span>
                </div>
                
                <?php if (!empty($category['description'])) { ?>
                  <p class="text-sm text-gray-600 mb-3"><?php echo htmlspecialchars($category['description']); ?></p>
                <?php } ?>
                
                <div class="flex gap-2">
                  <button class="editCategoryBtn text-xs px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition" 
                          data-category-id="<?php echo $category['category_id']; ?>"
                          data-name="<?php echo htmlspecialchars($category['name']); ?>"
                          data-description="<?php echo htmlspecialchars($category['description']); ?>"
                          data-color="<?php echo htmlspecialchars($category['color']); ?>">
                    Edit
                  </button>
                  <button class="deleteCategoryBtn text-xs px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition" 
                          data-category-id="<?php echo $category['category_id']; ?>"
                          data-name="<?php echo htmlspecialchars($category['name']); ?>">
                    Delete
                  </button>
                </div>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </main>

    <!-- Edit Category Modal -->
    <div id="editCategoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
      <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Edit Category</h3>
          <form id="editCategoryForm">
            <input type="hidden" id="editCategoryId" name="category_id">
            
            <div class="mb-4">
              <label for="editCategoryName" class="block text-sm font-medium text-gray-700 mb-2">Category Name:</label>
              <input type="text" id="editCategoryName" name="name" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" required>
            </div>
            
            <div class="mb-4">
              <label for="editCategoryDescription" class="block text-sm font-medium text-gray-700 mb-2">Description:</label>
              <input type="text" id="editCategoryDescription" name="description" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
            
            <div class="mb-4">
              <label for="editCategoryColor" class="block text-sm font-medium text-gray-700 mb-2">Color:</label>
              <input type="color" id="editCategoryColor" name="color" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
            
            <div class="flex gap-3">
              <button type="submit" class="flex-1 px-4 py-2 bg-brand-green text-white rounded-md hover:bg-green-700 transition">
                Update Category
              </button>
              <button type="button" id="cancelEditBtn" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script>
      $(document).ready(function() {
        // Handle add category form
        $('#addCategoryForm').on('submit', function(e) {
          e.preventDefault();
          
          var formData = {
            name: $('input[name="name"]').val(),
            description: $('input[name="description"]').val(),
            color: $('input[name="color"]').val(),
            action: 'add_category'
          };
          
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(response) {
              if (response.trim() === 'success') {
                location.reload();
              } else {
                alert('Failed to add category: ' + response);
              }
            },
            error: function() {
              alert('An error occurred while adding the category.');
            }
          });
        });
        
        // Handle edit category button
        $('.editCategoryBtn').on('click', function() {
          var categoryId = $(this).data('category-id');
          var name = $(this).data('name');
          var description = $(this).data('description');
          var color = $(this).data('color');
          
          $('#editCategoryId').val(categoryId);
          $('#editCategoryName').val(name);
          $('#editCategoryDescription').val(description);
          $('#editCategoryColor').val(color);
          $('#editCategoryModal').removeClass('hidden');
        });
        
        // Handle cancel edit
        $('#cancelEditBtn').on('click', function() {
          $('#editCategoryModal').addClass('hidden');
        });
        
        // Handle edit category form
        $('#editCategoryForm').on('submit', function(e) {
          e.preventDefault();
          
          var formData = {
            category_id: $('#editCategoryId').val(),
            name: $('#editCategoryName').val(),
            description: $('#editCategoryDescription').val(),
            color: $('#editCategoryColor').val(),
            action: 'edit_category'
          };
          
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(response) {
              if (response.trim() === 'success') {
                location.reload();
              } else {
                alert('Failed to update category: ' + response);
              }
            },
            error: function() {
              alert('An error occurred while updating the category.');
            }
          });
        });
        
        // Handle delete category
        $('.deleteCategoryBtn').on('click', function() {
          var categoryId = $(this).data('category-id');
          var name = $(this).data('name');
          
          if (confirm(`Are you sure you want to delete the category "${name}"? This will remove the category from all articles.`)) {
            $.ajax({
              type: "POST",
              url: "core/handleForms.php",
              data: {
                category_id: categoryId,
                action: 'delete_category'
              },
              success: function(response) {
                if (response.trim() === 'success') {
                  location.reload();
                } else {
                  alert('Failed to delete category: ' + response);
                }
              },
              error: function() {
                alert('An error occurred while deleting the category.');
              }
            });
          }
        });
      });
    </script>
  </body>
</html>
