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
  </head>
  <body class="bg-gradient-to-b from-blue-50 to-white min-h-screen flex flex-col">
    <?php include 'includes/navbar.php'; ?>
    <main class="container mx-auto px-6 py-10 max-w-4xl flex-1">
      <h1 class="text-3xl md:text-4xl font-extrabold text-center text-brand-green mb-8">Welcome, <span class="text-green-600"><?php echo htmlspecialchars($_SESSION['username']); ?></span></h1>

      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 mb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Post an Admin Message</h2>
        <div class="grid gap-4">
          <input type="text" name="title" placeholder="Input title here" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" required />
          <textarea name="description" placeholder="Message as admin" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue" required></textarea>
          
          <div class="grid gap-2">
            <label class="text-sm font-medium text-gray-700">Category (Optional)</label>
            <select name="category_id" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
              <option value="">Select a category...</option>
              <?php $categories = $categoryObj->getAllCategories(); ?>
              <?php foreach ($categories as $category) { ?>
                <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
              <?php } ?>
            </select>
          </div>
          
          <div class="grid gap-2">
            <label class="text-sm font-medium text-gray-700">Article Image (Optional)</label>
            <input type="file" name="article_image" accept="image/*" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
            <p class="text-xs text-gray-500">Supported formats: JPEG, PNG, GIF, WebP. Max size: 5MB</p>
          </div>
          <button type="submit" name="insertAdminArticleBtn" class="inline-block px-5 py-3 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition w-full">Submit</button>
        </div>
      </form>

      <?php $articles = $articleObj->getActiveArticles(); ?>
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php foreach ($articles as $article) { ?>
          <article class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <header class="mb-2">
              <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h3>
              <div class="flex items-center gap-2 mb-2">
                <?php if ($article['is_admin'] == 1) { ?>
                  <span class="inline-block bg-brand-blue text-white text-xs font-semibold px-2 py-1 rounded-full uppercase tracking-wide">Message From Admin</span>
                <?php } ?>
                <?php if (!empty($article['category_name'])) { ?>
                  <span class="inline-block text-xs font-semibold px-2 py-1 rounded-full text-white" style="background-color: <?php echo htmlspecialchars($article['category_color']); ?>">
                    <?php echo htmlspecialchars($article['category_name']); ?>
                  </span>
                <?php } ?>
              </div>
              <p class="text-sm text-gray-600 mt-1">
                <strong><?php echo htmlspecialchars($article['username']) ?></strong> · 
                <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
              </p>
            </header>
            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-4">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
              </div>
            <?php } ?>
            <p class="text-gray-800 whitespace-pre-line text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
          </article>
        <?php } ?>
      </section>
    </main>
  </body>
</html>