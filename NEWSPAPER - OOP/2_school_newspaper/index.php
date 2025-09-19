<?php
require_once 'writer/classloader.php';
$articles = $articleObj->getActiveArticles();
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>School Publication</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              green: '#355E3B',
              blue: '#6CCFF6',
              orange: '#FF8C42',
            },
          },
          fontFamily: {
            sans: ['Inter', 'Arial', 'sans-serif'],
          },
        },
      },
    };
  </script>

</head>
<body class="bg-gradient-to-b from-blue-50 to-white min-h-screen flex flex-col font-sans">

  <?php include 'includes/navbar.php'; ?>
  <header class="container mx-auto px-6 py-12 text-center">
    <h1 class="text-4xl md:text-5xl font-extrabold text-brand-green mb-4">Welcome to the School Publication</h1>
    <p class="text-lg md:text-xl text-gray-700 max-w-3xl mx-auto">Your go-to platform for insightful articles from our talented writers and administrators.</p>
  </header>

  <section class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10 mb-16">
    <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition">
      <img src="https://images.unsplash.com/photo-1577900258307-26411733b430?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0" alt="Writer working on content" class="w-full h-56 object-cover" />
      <div class="p-6">
        <h2 class="text-2xl font-bold mb-3 text-brand-green">Writer</h2>
        <p class="text-gray-700 mb-4">Content writers create clear, engaging, and informative content that helps businesses communicate their services or products effectively, build brand authority, attract and retain customers, and drive web traffic and conversions.</p>
        <a href="writer/login.php" class="inline-block px-5 py-3 bg-brand-orange text-white font-semibold rounded-md hover:bg-orange-600 transition">Go to Writer Login</a>
      </div>
    </article>

    <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition">
      <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0" alt="Admin managing content" class="w-full h-56 object-cover" />
      <div class="p-6">
        <h2 class="text-2xl font-bold mb-3 text-brand-blue">Admin</h2>
        <p class="text-gray-700 mb-4">Admin writers play a key role in content team development. They are the highest-ranking editorial authority responsible for managing the entire editorial process, and aligning all published material with the publication’s overall vision and strategy.</p>
        <a href="admin/login.php" class="inline-block px-5 py-3 bg-brand-blue text-white font-semibold rounded-md hover:bg-blue-600 transition">Go to Admin Login</a>
      </div>
    </article>
  </section>

  <main class="container mx-auto px-6 mb-16 max-w-4xl">
    <h2 class="text-3xl font-extrabold text-center text-brand-green mb-8">Latest Articles</h2>

    <?php if (!empty($articles)) : ?>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <?php foreach ($articles as $article) : ?>
          <article class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <header class="mb-3">
              <h3 class="text-xl font-semibold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h3>
              <?php if ($article['is_admin'] == 1) : ?>
                <span class="inline-block bg-brand-blue text-white text-xs font-semibold px-2 py-1 rounded-full uppercase tracking-wide">Message From Admin</span>
              <?php endif; ?>
              <p class="text-sm text-gray-600 mt-1">
                <strong><?php echo htmlspecialchars($article['username']); ?></strong> &middot; 
                <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>">
                  <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                </time>
              </p>
            </header>
            <?php if (!empty($article['image_path'])) : ?>
              <div class="mb-4">
                <img src="<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
              </div>
            <?php endif; ?>
            <p class="text-gray-800 whitespace-pre-line text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p class="text-center text-gray-500">No articles available at the moment.</p>
    <?php endif; ?>
  </main>

  <footer class="bg-brand-green text-white py-6 mt-auto">
    <div class="container mx-auto px-6 text-center text-sm">
      &copy; <?php echo date('Y'); ?> School Publication. All rights reserved.
    </div>
  </footer>

</body>
</html>
