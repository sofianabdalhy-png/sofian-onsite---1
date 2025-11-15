<?php include('inc/header.php'); ?>
<?php include('inc/data.php'); ?>

<!-- Carousel -->
<div id="libraryCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
  <div class="carousel-inner">
<div class="carousel-item active">
  <img src="images/pexels-cottonbro-6214937.jpg" class="d-block w-100" style="height:500px; object-fit:cover;" alt="Library Image">
</div>
<div class="carousel-item">
  <img src="images/pexels-mikhail-nilov-6981010.jpg" class="d-block w-100" style="height:500px; object-fit:cover;" alt="Books">
</div>
<div class="carousel-item">
  <img src="images/pexels-nitin-arya-386173-1029141.jpg" class="d-block w-100" style="height:500px; object-fit:cover;" alt="Library">
</div>

  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#libraryCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#libraryCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<h2 class="text-center mb-4">Featured Books</h2>
<div class="row">
  <?php foreach ($books as $id => $book): ?>
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="images/<?php echo $book['img']; ?>" class="card-img-top" alt="<?php echo $book['title']; ?>">
        <div class="card-body">
          <h5 class="card-title"><?php echo $book['title']; ?></h5>
          <p class="card-text"><em>by <?php echo $book['author']; ?></em></p>
          <a href="details.php?id=<?php echo $id; ?>" class="btn btn-primary">Learn More</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include('inc/footer.php'); ?>
