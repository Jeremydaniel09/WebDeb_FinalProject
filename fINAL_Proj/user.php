<?php 
$serverName = "LAPTOP-IPDOVT5F\SQLEXPRESS01";
$connectionOptions = [
    "Database" => "DLSU",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn == false)
    die(print_r(sqlsrv_errors(), true));

$user = $_GET["user"];
$view = $_GET["view"] ?? "home";
$notice = "";

if (isset($_POST["save_profile"])) {
    $pname = $_POST["pname"];
    $pavatar = $_POST["pavatar"];
    $psports = $_POST["psports"];
    $pskill = $_POST["pskill"];

    $sqlP = "UPDATE dbo.UserProfiles SET FullName='$pname', Avatar='$pavatar', PreferredSports='$psports', SkillLevel='$pskill' WHERE Username='$user'";
    sqlsrv_query($conn, $sqlP);
    $notice = "Profile saved!";
}

if (isset($_POST["join_open"])) {
    $sessionTitle = $_POST["session_title"];
    $user1User = $user;
    $user1Session = $sessionTitle;
    $sqlJ = "INSERT INTO dbo.Bookings(Username, BookingType, Details) VALUES('$user1User', 'Open Play', '$user1Session')";
    sqlsrv_query($conn, $sqlJ);
    $notice = "Joined open play session: $sessionTitle";
}

$profile = [
    "FullName" => $user,
    "Avatar" => "?",
    "PreferredSports" => "Pickleball",
    "SkillLevel" => "Intermediate"
];
$user1LookupUser = $user;
$resP = sqlsrv_query($conn, "SELECT TOP 1 * FROM dbo.UserProfiles WHERE Username='$user1LookupUser'");
if ($resP) {
    $rowP = sqlsrv_fetch_array($resP, SQLSRV_FETCH_ASSOC);
    if ($rowP) $profile = $rowP;
}

$showWelcomePopup = ($user != "" && $view != "profile" && $notice == "" && $_SERVER["REQUEST_METHOD"] != "POST");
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
        <a class="Logo d-flex align-items-center gap-2 text-decoration-none" href="user.php?user=<?php echo $user; ?>">
          <div class="brand-icon">
            <i class="fa-solid fa-dragon"></i>
          </div>
          <div>
            <div class="Name">Ziara Court</div>
            <div class="Info">PickleBall Center</div>
          </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto me-lg-3 mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="user.php?user=<?php echo $user; ?>#Info">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="user.php?user=<?php echo $user; ?>#Open_Rental">Open Court</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="rental.php?user=<?php echo $user; ?>">Quick Book</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="user.php?user=<?php echo $user; ?>#Court">Courts</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.html">Log Out</a>
            </li>
          </ul>
          <a href="user.php?user=<?php echo $user; ?>&view=profile" class="btn btn-warning fw-bold"><?php echo $user; ?></a>
        </div>
      </div>
    </nav>

    <?php if ($showWelcomePopup) { ?>
      <div class="modal fade" id="loginWelcomeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content bg-dark text-white border-warning">
            <div class="modal-header border-secondary">
              <h5 class="modal-title text-warning fw-bold">Welcome to Ziara Court!</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p class="mb-1 fw-semibold">Welcome, <?php echo $user; ?>! You have successfully logged in.</p>
              <p class="text-light small mb-0">Browse available courts, join open play sessions, or manage your profile anytime.</p>
            </div>
            <div class="modal-footer border-secondary">
              <button type="button" class="btn btn-warning fw-bold" data-bs-dismiss="modal">Start Exploring</button>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>

    <?php if ($notice != "") { ?>
      <div class="container mt-3">
        <div class="alert alert-success"><?php echo $notice; ?></div>
      </div>
    <?php } ?>

    <?php if ($view == "profile") { ?>
      <section class="py-5">
        <div class="container">
          <div class="row g-4">
            <div class="col-lg-5">
              <div class="card bg-dark text-white border-secondary p-4 rounded-4">
                <h4 class="fw-bold mb-3">Channel Profile Setup</h4>
                <?php if ($profile["Avatar"] != "" && $profile["Avatar"] != "?") { ?>
                  <img src="<?php echo $profile["Avatar"]; ?>" alt="Avatar" class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;">
                <?php } ?>
                <form method="post" action="user.php?user=<?php echo $user; ?>&view=profile">
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="pname" class="form-control" value="<?php echo $profile["FullName"]; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Avatar</label>
                    <input type="text" name="pavatar" class="form-control" value="<?php echo $profile["Avatar"]; ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Preferred Sports</label>
                    <input type="text" name="psports" class="form-control" value="<?php echo $profile["PreferredSports"]; ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Skill Level</label>
                    <select name="pskill" class="form-select">
                      <option <?php if ($profile["SkillLevel"] == "Beginner") echo "selected"; ?>>Beginner</option>
                      <option <?php if ($profile["SkillLevel"] == "Intermediate") echo "selected"; ?>>Intermediate</option>
                      <option <?php if ($profile["SkillLevel"] == "Advanced") echo "selected"; ?>>Advanced</option>
                    </select>
                  </div>
                  <button type="submit" name="save_profile" class="btn btn-warning fw-bold w-100">Save Profile</button>
                </form>
              </div>
            </div>

            <div class="col-lg-7">
              <div class="card bg-dark text-white border-secondary p-4 rounded-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="fw-bold mb-0">Browse Courts &amp; Join Open Play</h5>
                  <a href="rental.php?user=<?php echo $user; ?>" class="btn btn-sm btn-warning fw-bold">Book Court</a>
                </div>
                <?php
                $resOP = sqlsrv_query($conn, "SELECT * FROM dbo.OpenPlaySessions");
                if ($resOP) {
                    while ($op = sqlsrv_fetch_array($resOP, SQLSRV_FETCH_ASSOC)) {
                ?>
                  <form action="rental.php" method="get" class="d-flex justify-content-between align-items-center border-bottom border-secondary py-2">
                    <div>
                      <strong><?php echo $op["Title"]; ?></strong>
                      <div class="small text-light"><?php echo $op["ScheduleDate"]; ?> | <?php echo $op["TimeSlot"]; ?></div>
                    </div>
                    <input type="hidden" name="user" value="<?php echo $user; ?>">
                    <input type="hidden" name="session_id" value="<?php echo (int)$op["SessionID"]; ?>">
                    <input type="hidden" name="bdate" value="<?php echo $op["ScheduleDate"]; ?>">
                    <button type="submit" class="btn btn-sm btn-warning fw-bold">Join</button>
                  </form>
                <?php
                    }
                }
                ?>
              </div>

              <div class="card bg-dark text-white border-secondary p-4 rounded-4">
                <h5 class="fw-bold mb-3">Booking History</h5>
                <table class="table table-dark table-sm mb-0">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Type</th>
                      <th>Details</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $user1HistUser = $user;
                    $resH = sqlsrv_query($conn, "SELECT * FROM dbo.Bookings WHERE Username='$user1HistUser' ORDER BY BookingID DESC");
                    if ($resH) {
                        while ($b = sqlsrv_fetch_array($resH, SQLSRV_FETCH_ASSOC)) {
                    ?>
                      <tr>
                        <td><?php echo $b["BookingID"]; ?></td>
                        <td><?php echo $b["BookingType"]; ?></td>
                        <td><?php echo $b["Details"]; ?></td>
                      </tr>
                    <?php
                        }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php } else { ?>
      <section id="Hero" class="text-white">
        <div class="container col-xxl-8 px-4 py-5">
          <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
            <div class="col-10 col-sm-8 col-lg-6">
            </div>
            <div class="col-lg-6">
              <h1 class="display-5 fw-bold text-white lh-1 mb-3">Ziara Court <span class="text-warning">PickleBall Center</span></h1>
              <p class="lead">Clean courts, organized sessions, and an active community ready to play.</p>
              <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <a href="rental.php?user=<?php echo $user; ?>" class="btn btn-warning btn-lg px-4 me-md-2 fw-bold">Book Now</a>
                <a href="#Court" class="btn btn-outline-light btn-lg px-4">Explore Courts</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="Info" class="py-4">
        <div class="container">
          <div class="row mb-4">
            <div class="col-12">
              <div class="card">
                <div class="card-header">Featured</div>
                <div class="card-body">
                  <h5 class="card-title">Weekend Pickleball Open Play Mixer</h5>
                  <p class="card-text">Join players of all skill levels for rotated doubles matches, paddle stacking, and friendly competition on our tournament-grade acrylic courts.</p>
                  <a href="#Open_Rental" class="btn btn-primary">Join Open Play</a>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-4">
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102325.jpg" class="card-img-top" alt="Private Court Rental" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Private Court Rental</h5>
                  <p class="card-text">Reserve a dedicated indoor court by the hour for solo drills, private coaching, or matches with your own group.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102233.jpg" class="card-img-top" alt="Open Play Sessions" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Open Play Sessions</h5>
                  <p class="card-text">Drop into organized Beginner, Intermediate, and Advanced sessions with balanced court rotations and zero hassle.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card h-100" style="width: 18rem;">
                <img src="Screenshot 2026-12-04 102130.jpg" class="card-img-top" alt="Paddle and Ball Rentals" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                  <h5 class="card-title">Paddle &amp; Gear Rentals</h5>
                  <p class="card-text">No gear yet? Rent pro-grade carbon paddles and outdoor balls right at the front desk before your match.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="Open_Rental" class="py-5">
        <div class="container">
          <div class="row align-items-center g-0">
            <div class="col-lg-7">
              <img src="what-is-pickleball-and-how-do-you-play-it.jpg" alt="Ziara Court Pickleball" class="img-fluid rounded-4 shadow open-rental-img">
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0 open-rental-overlap">
              <div class="card open-rental-card text-white p-4 p-md-5 rounded-4 shadow-lg">
                <span class="text-uppercase small fw-bold open-rental-tag mb-2">Open Play Sessions</span>
                <h2 class="fw-bold mb-3">WHERE PASSION MEETS PLAY</h2>
                <p class="mb-3">Experience organized pickleball sessions and quality court time.</p>
                <p class="text-light small mb-4">Play on well-kept courts with a structured rotation so you spend less time waiting and more time on the court.</p>
                <div>
                  <a href="user.php?user=<?php echo $user; ?>&view=profile" class="btn open-rental-btn fw-bold px-4 py-2">JOIN OPEN PLAY</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="Rentals" class="py-5">
        <div class="container">
          <div class="card bg-dark text-white rounded-4 overflow-hidden shadow border-0 p-3 p-md-4">
            <div class="row g-4 align-items-center">
              <div class="col-md-5 p-3 p-md-4">
                <p class="text-warning small fw-bold mb-2">QUICK COURT FINDER</p>
                <h2 class="fw-bold mb-3">Choose. Check. <span class="text-warning">Get on court.</span></h2>
                <p class="text-light small mb-4">Jump straight to the live schedule and reserve your court slot in seconds.</p>
                <p class="small mb-2"><span class="badge rounded-pill bg-warning text-dark me-2">01</span> Choose a court</p>
                <p class="small mb-2"><span class="badge rounded-pill bg-warning text-dark me-2">02</span> Pick a date &amp; time</p>
                <p class="small mb-0"><span class="badge rounded-pill bg-warning text-dark me-2">03</span> Confirm reservation</p>
              </div>

              <div class="col-md-7">
                <div class="bg-white text-dark rounded-4 p-4">
                  <form action="rental.php" method="get">
                    <input type="hidden" name="user" value="<?php echo $user; ?>">
                    <div class="row g-3 mb-3">
                      <div class="col-md-6">
                        <label class="form-label small fw-bold">COURT</label>
                        <select name="court" class="form-select">
                          <option selected>Select court</option>
                          <option value="Court 1">Court 1</option>
                          <option value="Court 2">Court 2</option>
                          <option value="Court 3">Court 3</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-bold">PLAYING DATE</label>
                        <input type="date" name="bdate" class="form-control">
                      </div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 mb-3">CHECK AVAILABLE SLOTS</button>
                    <p class="text-muted small mb-0">Availability and court rates are confirmed before payment.</p>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="Court" class="py-5">
        <div class="container">
          <div class="card bg-dark text-white rounded-4 shadow border-0 p-4 p-md-5 text-center">
            <div class="card-body">
              <p class="text-uppercase text-warning fw-bold small mb-2">Court View &amp; Rental</p>
              <h3 class="card-title fw-bold mb-3">Explore Our <span class="text-warning">Pickleball Courts</span></h3>
              <p class="text-light mb-4">Browse all available courts, check surface details, lighting, and hourly rental rates before booking your session.</p>
              <a href="court.php?user=<?php echo $user; ?>" class="btn btn-warning fw-bold px-4 py-2">View Courts</a>
            </div>
          </div>
        </div>
      </section>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($showWelcomePopup) { ?>
      <script>
        document.addEventListener("DOMContentLoaded", function () {
          var modalEl = document.getElementById("loginWelcomeModal");
          if (modalEl && typeof bootstrap !== "undefined") {
            var welcomeModal = new bootstrap.Modal(modalEl);
            welcomeModal.show();
          }
        });
      </script>
    <?php } ?>
  </body>
</html>