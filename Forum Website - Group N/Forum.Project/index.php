<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - SportSphere</title>
  <link rel="icon" href="Uploads/images/logo.png" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/index.css">
</head>
<body>

  <!-- Navigation bar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark" style="background-color: red;">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="Uploads/images/logo.png" alt="Logo" height="60" style="margin-top: -10px; margin-bottom: -10px;"/>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- navigation links -->
      <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
        <ul class="navbar-nav" style="gap: 20px;">
          <li class="nav-item"><a class="nav-link active" href="index.php">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.html">GALLERY</a></li>
          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="False">CATEGORIES</a>
          <ul class="dropdown-menu" arialebelledby="categoriesDropdown">
            <li><a class="dropdown-item" href="boxing.php">Boxing</a></li>
            <li><a class="dropdown-item" href="cricket.php">Cricket</a></li>
            <li><a class="dropdown-item" href="football.php">Football</a></li>
            <li><a class="dropdown-item" href="rugby.php">Rugby</a></li>
            <li><a class="dropdown-item" href="formula1.php">Formula 1</a></li>
            <li><a class="dropdown-item" href="basketball.php">Basketball</a></li>
          </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="sitemap.html">SITE MAP</a></li>
          <li class="nav-item"><a class="nav-link" href="aboutus.html">ABOUT US</a></li>
        </ul>
      </div>

      <!-- Search bar -->
      <div class="d-flex aligns-items-center" style="gap: 1.5rem;">
        <form class="d-flex" method="GET" action="search.php" >
          <input class="form-control me-2" type="search" name="query" placeholder="Search categories..." aria-label="Search" />
          <button class="btn btn-outline-light" type="submit">Search</button>
        </form>

        <!-- logout button -->
        <a href="login.php" class="btn btn-danger">Logout</a>
      </div>

    </div>
  </nav>

  <!-- Heading -->
  <div class="container text-center my-5">
    <h1 class="fw-bold">Connect, Discuss and Share Your Passion for Sports</h1>
  </div>

  <!-- Sports Category -->
  <div class="container">
    <div class="row g-4">

      <!-- Boxing -->
      <div class="col-md-3 col-sm-6">
        <a href="boxing.php" class="text-decoration-none">
          <div class="card sport-card position-relative overflow-hidden border-0">
            <img src="Uploads/images/Boxing.jpeg" class="img-fluid" alt="Boxing">
            <div class="sport-title-overlay position-absolute top-50 start-50 translate-middle text-white fw-bold fs-4 text-center">
              BOXING
            </div>
          </div>
        </a>
      </div>

      <!-- Cricket -->
      <div class="col-md-3 col-sm-6">
        <a href="cricket.php" class="text-decoration-none">
          <div class="card sport-card position-relative overflow-hidden border-0">
            <img src="Uploads/images/Cricket.jpeg" class="img-fluid" alt="Cricket">
            <div class="sport-title-overlay position-absolute top-50 start-50 translate-middle text-white fw-bold fs-4 text-center">
              CRICKET
            </div>
          </div>
        </a>
      </div>

      <!-- Football -->
      <div class="col-md-3 col-sm-6">
        <a href="football.php" class="text-decoration-none">
          <div class="card sport-card position-relative overflow-hidden border-0">
            <img src="Uploads/images/Football.jpeg" class="img-Fluid" alt="Football">
            <div class="sport-title-overlay position-absolute top-50 start-50 translate-middle text-white fw-bold fs-4 text-center">
              FOOTBALL
            </div>
          </div>
        </a>
      </div>

      <!-- Rugby -->
      <div class="col-md-3 col-sm-6">
        <a href="rugby.php" class="text-decoration-none">
          <div class="card sport-card position-relative overflow-hidden border-0">
            <img src="Uploads/images/Rugby.jpeg" class="img-Fluid" alt="Rugby">
            <div class="sport-title-overlay position-absolute top-50 start-50 translate-middle text-white fw-bold fs-4 text-center">
              RUGBY
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-4 mt-5">
    <h5>Developed by <a href="aboutus.html" class="text-info">Group N</a></h5>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>