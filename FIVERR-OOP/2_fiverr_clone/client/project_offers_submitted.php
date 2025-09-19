<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! Here are all the submitted project offers!</div>
      <div class="row justify-content-center">
        <div class="col-md-12">
          <?php $offers = $offerObj->getOffers(); ?>
          <?php if (!$offers || count($offers) === 0): ?>
            <div class="alert alert-info mt-4">No offers submitted yet.</div>
          <?php else: ?>
            <div class="table-responsive mt-4">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>Offer ID</th>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Description</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($offers as $offer): ?>
                    <tr>
                      <td><?php echo (int)$offer['offer_id']; ?></td>
                      <td><?php echo htmlspecialchars($offer['username']); ?></td>
                      <td><?php echo htmlspecialchars($offer['contact_number'] ?? ''); ?></td>
                      <td><?php echo htmlspecialchars($offer['description']); ?></td>
                      <td><?php echo htmlspecialchars($offer['offer_date_added']); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </body>
</html>