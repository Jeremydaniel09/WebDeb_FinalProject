<?php
$user1Search = trim($_GET["search_court"] ?? "");
$user1Location = $_GET["location"] ?? "All";
$user1User = $_GET["user"] ?? "";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZiaraCourt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="2Finalproj.css">
  </head>
  <body>
    <div class="topbarnav container py-2">
      <div class="status-dot"></div>
      <h10>DAILY SCHEDULE</h10> <h10>10:00 AM - 12:00 PM</h10>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
      <div class="container-fluid">
        <a class="Logo d-flex align-items-center gap-2 text-decoration-none" href="user.php?user=<?php echo $user1User; ?>">
          <div class="brand-icon">
            <i class="fa-solid fa-dragon"></i>
          </div>
          <div>
            <div class="Name">Ziara Court</div>
            <div class="Info">PickleBall Center</div>
          </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto me-lg-3 mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="user.php?user=<?php echo $user1User; ?>#Info">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="user.php?user=<?php echo $user1User; ?>#Open_Rental">Open Court</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="rental.php?user=<?php echo $user1User; ?>">Quick Book</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="court.php?user=<?php echo $user1User; ?>">Courts</a>
            </li>
          </ul>
          <?php if ($user1User !== "") { ?>
            <a href="user.php?user=<?php echo $user1User; ?>&view=profile" class="btn btn-warning fw-bold"><?php echo $user1User; ?></a>
          <?php } else { ?>
            <a href="login.html" class="btn btn-outline-light">Login</a>
          <?php } ?>
        </div>
      </div>
    </nav>

    <section id="Info" class="py-4">
      <div class="container">
        <div class="row mb-4">
          <div class="col-12">
            <div class="card">
              <div class="card-header">Court Venues</div>
              <div class="card-body">
                <h5 class="card-title">Search Filter Courts</h5>
                <form action="court.php" method="get" class="row g-3 mt-1">
                  <?php if ($user1User !== "") { ?>
                    <input type="hidden" name="user" value="<?php echo $user1User; ?>">
                  <?php } ?>
                  <div class="col-md-5">
                    <input type="text" name="search_court" class="form-control" placeholder="Search court name" value="<?php echo $user1Search; ?>">
                  </div>
                  <div class="col-md-4">
                    <select name="location" class="form-select">
                      <option value="All" <?php if ($user1Location == "All") echo "selected"; ?>>All Locations</option>
                      <option value="Dasmarinas" <?php if ($user1Location == "Dasmarinas") echo "selected"; ?>>Dasmarinas</option>
                      <option value="Bacoor" <?php if ($user1Location == "Bacoor") echo "selected"; ?>>Bacoor</option>
                      <option value="Imus" <?php if ($user1Location == "Imus") echo "selected"; ?>>Imus</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Filter Results</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <?php if (($user1Location == "All" || $user1Location == "Dasmarinas") && ($user1Search == "" || stripos("Court 1", $user1Search) !== false)) { ?>
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102325.jpg" class="card-img-top" alt="Court 1" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Court 1</h5>
                  <p class="card-text">Dasmarinas — Indoor acrylic court.</p>
                  <a href="rental.php?user=<?php echo $user1User; ?>&location=Dasmarinas&court=Court%201" class="btn btn-primary">Book Now</a>
                </div>
              </div>
            </div>
          <?php } ?>

          <?php if (($user1Location == "All" || $user1Location == "Bacoor") && ($user1Search == "" || stripos("Court 2", $user1Search) !== false)) { ?>
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102233.jpg" class="card-img-top" alt="Court 2" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Court 2</h5>
                  <p class="card-text">Bacoor — Indoor acrylic court.</p>
                  <a href="rental.php?user=<?php echo $user1User; ?>&location=Bacoor&court=Court%202" class="btn btn-primary">Book Now</a>
                </div>
              </div>
            </div>
          <?php } ?>

          <?php if (($user1Location == "All" || $user1Location == "Imus") && ($user1Search == "" || stripos("Court 3", $user1Search) !== false)) { ?>
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102130.jpg" class="card-img-top" alt="Court 3" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Court 3</h5>
                  <p class="card-text">Imus — Covered court.</p>
                  <a href="rental.php?user=<?php echo $user1User; ?>&location=Imus&court=Court%203" class="btn btn-primary">Book Now</a>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>