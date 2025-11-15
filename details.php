<?php
include('inc/header.php');
include('inc/data.php');

if (!isset($_GET['id']) || !isset($books[$_GET['id']])) {
  header('Location: index.php');
  exit;
}

$id = $_GET['id'];
$book = $books[$id];
?>

<div class="row mt-4">
  <div class="col-md-4">
    <img src="images/<?php echo $book['img']; ?>" class="img-fluid rounded" alt="<?php echo $book['title']; ?>">
  </div>
  <div class="col-md-8">
    <h2><?php echo $book['title']; ?></h2>
    <h5 class="text-muted">by <?php echo $book['author']; ?></h5>
    <p class="mt-3"><?php echo $book['desc']; ?></p>
    <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
  </div>
</div>

<?php include('inc/footer.php'); ?>
