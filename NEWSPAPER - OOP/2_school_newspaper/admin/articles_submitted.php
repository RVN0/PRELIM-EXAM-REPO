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
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Your Submitted Articles</h1>
      <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php foreach ($articles as $article) { ?>
          <article class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition articleCard">
            <header class="mb-2">
              <h2 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h2>
              <div class="flex items-center gap-2 mb-2">
                <?php if (!empty($article['category_name'])) { ?>
                  <span class="inline-block text-xs font-semibold px-2 py-1 rounded-full text-white" style="background-color: <?php echo htmlspecialchars($article['category_color']); ?>">
                    <?php echo htmlspecialchars($article['category_name']); ?>
                  </span>
                <?php } ?>
              </div>
              <p class="text-sm text-gray-600"><?php echo htmlspecialchars($article['username']) ?> · 
                <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
              </p>
            </header>
            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-4">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
              </div>
            <?php } ?>
            <p class="text-gray-800 whitespace-pre-line mb-4 text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="inline-block px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition mb-4 deleteArticleBtn" value="Delete">
            </form>

            <div class="updateArticleForm hidden">
              <h3 class="text-lg font-semibold mb-2">Edit the article</h3>
              <form action="core/handleForms.php" method="POST" class="grid gap-3">
                <input type="text" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                <textarea name="description" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue"><?php echo htmlspecialchars($article['content']); ?></textarea>
                
                <select name="category_id" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                  <option value="">No category</option>
                  <?php $categories = $categoryObj->getAllCategories(); ?>
                  <?php foreach ($categories as $category) { ?>
                    <option value="<?php echo $category['category_id']; ?>" <?php echo ($article['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                  <?php } ?>
                </select>
                
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="mt-2 inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition" name="editArticleBtn" value="Save Changes">
              </form>
            </div>
          </article>
        <?php } ?>
      </section>
    </main>
    <script>
      $('.articleCard').on('dblclick', function (event) {
        var updateArticleForm = $(this).find('.updateArticleForm');
        updateArticleForm.toggleClass('hidden');
      });

      $('.deleteArticleForm').on('submit', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article?")) {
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
    </script>
  </body>
</html>