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
    <main class="container mx-auto px-6 py-10 max-w-4xl">
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Pending Articles</h1>
          <?php $articles = $articleObj->getArticles(); ?>
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <?php foreach ($articles as $article) { ?>
          <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition articleCard">
            <div>
              <h2 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h2>
              <p class="text-sm text-gray-600"><?php echo htmlspecialchars($article['username']) ?> · 
                <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
              </p>
              <?php if ($article['is_active'] == 0) { ?>
                <p class="text-red-600 font-semibold">Status: PENDING</p>
              <?php } ?>
              <?php if ($article['is_active'] == 1) { ?>
                <p class="text-green-600 font-semibold">Status: ACTIVE</p>
              <?php } ?>
              <?php if (!empty($article['image_path'])) { ?>
                <div class="mb-4">
                  <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
                </div>
              <?php } ?>
              <p class="text-gray-800 whitespace-pre-line mb-4 text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?> </p>
              <form class="deleteArticleForm mb-3">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <input type="submit" class="inline-block px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition mb-4 deleteArticleBtn" value="Delete">
              </form>
              <form class="updateArticleStatus grid gap-2 md:flex md:items-center md:gap-3">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <select name="is_active" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue is_active_select max-w-xs" article_id=<?php echo $article['article_id']; ?>>
                  <option value="">Select an option</option>
                  <option value="0">Pending</option>
                  <option value="1">Active</option>
                </select>
              </form>
              <div class="updateArticleForm hidden mt-4">
                <h3 class="text-lg font-semibold mb-2">Edit the article</h3>
                <form action="core/handleForms.php" method="POST" class="grid gap-3">
                  <input type="text" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                  <textarea name="description" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="mt-2 inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition" name="editArticleBtn" value="Save Changes">
                </form>
              </div>
            </div>
          </div>  
          <?php } ?>
          </div> 
    </main>
    <script>
      $('.deleteArticleForm').on('submit', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article? The author will be notified.")) {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Deletion failed");
              }
            }
          })
        }
      })

      $('.is_active_select').on('change', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).attr('article_id'),
          status: $(this).val(),
          updateArticleVisibility:1
        }

        if (formData.article_id != "" && formData.status != "") {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Visibility update failed");
              }
            }
          })
        }
      })
    </script>
  </body>
</html>