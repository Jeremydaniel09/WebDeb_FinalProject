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

$user = $_GET["user"] ?? "";
$msg = "";
$msgType = "success";
$isRental = false;
$btype = "Court Booking";

$prefillCourt = $_GET["court"] ?? "";
$prefillDate = $_GET["bdate"] ?? "";

$safeUser = $user;
$userLookup = sqlsrv_query($conn, "SELECT UserID FROM dbo.Accountinfo WHERE Username = '$safeUser'");
$userRow = $userLookup ? sqlsrv_fetch_array($userLookup, SQLSRV_FETCH_ASSOC) : null;
$uid = $userRow ? (int)$userRow["UserID"] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_rental"])) {
    $court = $_POST["court"];
    $bdate = $_POST["bdate"];
    $tslot = $_POST["tslot"];
    $rental = $_POST["rental"];

    $safeCourt = $court;
    $safeDate = $bdate;
    $safeSlot = $tslot;

    $checkSql = "SELECT TOP 1 BookingID, Details FROM dbo.Bookings WHERE BookingType = 'Court Booking' AND Details LIKE '$safeCourt | $safeDate | $safeSlot |%'";
    $checkRes = sqlsrv_query($conn, $checkSql);
    if ($checkRes === false)
        die(print_r(sqlsrv_errors(), true));

    $existing = sqlsrv_fetch_array($checkRes, SQLSRV_FETCH_ASSOC);

    if ($existing) {
        $msgType = "danger";
        $existingDetails = $existing["Details"] ?? "";
        $retryLink = " <a href='rental.php?user=" . $user . "' class='alert-link fw-bold'>Try another schedule on rental.php</a>.";

        if (preg_match('/Blocked \((.*?)\)/i', $existingDetails, $matches)) {
            $reasonText = trim($matches[1]);
            $reasonLower = strtolower($reasonText);

            if (strpos($reasonLower, "maintenance") !== false) {
                $msg = "Unavailable due to maintenance! <strong>" . $court . "</strong> on <strong>" . $bdate . "</strong> (" . $tslot . ") is closed for maintenance (" . $reasonText . ")." . $retryLink;
            } elseif (strpos($reasonLower, "holiday") !== false) {
                $msg = "Unavailable due to holiday! <strong>" . $court . "</strong> on <strong>" . $bdate . "</strong> (" . $tslot . ") is closed for a holiday (" . $reasonText . ")." . $retryLink;
            } else {
                $msg = "Slot unavailable (" . $reasonText . ")! <strong>" . $court . "</strong> on <strong>" . $bdate . "</strong> (" . $tslot . ") is blocked." . $retryLink;
            }
        } else {
            $msg = "Schedule already booked! <strong>" . $court . "</strong> on <strong>" . $bdate . "</strong> (" . $tslot . ") is taken." . $retryLink;
        }
    } else {
        if ($rental != "None") {
            $isRental = true;
            $modeLabel = "With Rental (" . $rental . ")";
        } else {
            $isRental = false;
            $modeLabel = "Court Only (No Rental)";
        }

        $details = "$court | $bdate | $tslot | $modeLabel";
        $safeBtype = $btype;
        $safeDetails = $details;

        if ($uid > 0) {
            $sql = "INSERT INTO dbo.Bookings(UserID, Username, BookingType, Details) VALUES($uid, '$safeUser', '$safeBtype', '$safeDetails')";
        } else {
            $sql = "INSERT INTO dbo.Bookings(Username, BookingType, Details) VALUES('$safeUser', '$safeBtype', '$safeDetails')";
        }

        $res = sqlsrv_query($conn, $sql);
        if ($res === false)
            die(print_r(sqlsrv_errors(), true));

        $resMax = sqlsrv_query($conn, "SELECT MAX(BookingID) AS BID FROM dbo.Bookings");
        $rowMax = sqlsrv_fetch_array($resMax, SQLSRV_FETCH_ASSOC);
        $bid = $rowMax["BID"];

        if ($isRental) {
            $msgType = "warning";
            $msg = "Rental included! Booking #$bid saved under <strong>$btype</strong> ($rental).";
        } else {
            $msgType = "success";
            $msg = "Court-only booking! Booking #$bid saved with <strong>no rental gear</strong>.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_open_play"])) {
    $sessionId = (int)$_POST["session_id"];

    $opQuery = sqlsrv_query($conn, "SELECT * FROM dbo.OpenPlaySessions WHERE SessionID = $sessionId");
    $opRow = $opQuery ? sqlsrv_fetch_array($opQuery, SQLSRV_FETCH_ASSOC) : null;

    if ($opRow) {
        $details = $opRow["Title"] . " | " . $opRow["ScheduleDate"] . " | " . $opRow["TimeSlot"];
        $safeDetails = $details;

        if ($uid > 0) {
            $sqlPart = "INSERT INTO dbo.OpenPlayParticipants(SessionID, UserID) VALUES($sessionId, $uid)";
            $resPart = sqlsrv_query($conn, $sqlPart);
            if ($resPart === false)
                die(print_r(sqlsrv_errors(), true));

            $sqlBook = "INSERT INTO dbo.Bookings(UserID, Username, BookingType, Details) VALUES($uid, '$safeUser', 'Open Play', '$safeDetails')";
        } else {
            $sqlBook = "INSERT INTO dbo.Bookings(Username, BookingType, Details) VALUES('$safeUser', 'Open Play', '$safeDetails')";
        }

        $resBook = sqlsrv_query($conn, $sqlBook);
        if ($resBook === false)
            die(print_r(sqlsrv_errors(), true));

        $msgType = "success";
        $msg = "Joined <strong>Open Play</strong>: " . $opRow["Title"] . " (" . $opRow["TimeSlot"] . ").";
    }
}

$checkDate = $_GET["check_date"] ?? ($_POST["bdate"] ?? ($prefillDate !== "" ? $prefillDate : date("Y-m-d")));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkDate)) {
    $checkDate = date("Y-m-d");
}

$courtsList = ["Court 1", "Court 2", "Court 3"];
$slotsList = ["10:00 AM - 12:00 PM", "01:00 PM - 03:00 PM", "03:00 PM - 05:00 PM"];
$bookedMap = [];

$safeCheckDate = $checkDate;
$availSql = "SELECT Details FROM dbo.Bookings WHERE BookingType = 'Court Booking' AND Details LIKE '% | $safeCheckDate | %'";
$availRes = sqlsrv_query($conn, $availSql);
if ($availRes) {
    while ($bRow = sqlsrv_fetch_array($availRes, SQLSRV_FETCH_ASSOC)) {
        $parts = explode(" | ", $bRow["Details"] ?? "");
        if (count($parts) >= 3) {
            $cName = trim($parts[0]);
            $cDate = trim($parts[1]);
            $cSlot = trim($parts[2]);
            $cExtra = trim($parts[3] ?? "");
            if ($cDate === $checkDate) {
                if (preg_match('/Blocked \((.*?)\)/i', $cExtra, $m)) {
                    $bookedMap[$cName][$cSlot] = "Blocked (" . trim($m[1]) . ")";
                } else {
                    $bookedMap[$cName][$cSlot] = "Booked";
                }
            }
        }
    }
}

$sessionsList = [];
$resSessions = sqlsrv_query($conn, "SELECT * FROM dbo.OpenPlaySessions ORDER BY SessionID ASC");
if ($resSessions) {
    while ($s = sqlsrv_fetch_array($resSessions, SQLSRV_FETCH_ASSOC)) {
        $sessionsList[] = $s;
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Court Booking  Open Play - Ziara Court</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="2Finalproj.css">
  </head>
  <body class="bg-dark text-white">
    <div class="container py-5">
      <div class="row justify-content-center g-4">
        <div class="col-12 col-lg-7">
          <div class="card bg-dark text-white border-secondary p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="fw-bold text-warning mb-0">Court Booking Open Play</h3>
              <a href="user.php?user=<?php echo $user; ?>&view=profile" class="btn btn-outline-warning btn-sm fw-bold">Dashboard</a>
            </div>

            <?php if ($msg != "") { ?>
              <div class="alert alert-<?php echo $msgType; ?> <?php echo $msgType == 'warning' ? 'text-dark' : ''; ?>">
                <?php echo $msg; ?>
              </div>
            <?php } ?>

            <ul class="nav nav-pills mb-4" id="bookingTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="rental-tab" data-bs-toggle="pill" data-bs-target="#rental-pane" type="button" role="tab">Court Booking</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="openplay-tab" data-bs-toggle="pill" data-bs-target="#openplay-pane" type="button" role="tab">Open Play</button>
              </li>
            </ul>

            <div class="tab-content">
              <div class="tab-pane fade show active" id="rental-pane" role="tabpanel">
                <form method="post" action="rental.php?user=<?php echo $user; ?>">
                  <div class="mb-3">
                    <label class="form-label">Booking Type</label>
                    <input type="text" class="form-control" value="Court Booking" readonly>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Court</label>
                    <select name="court" class="form-select">
                      <option value="Court 1" <?php if ($prefillCourt == "Court 1") echo "selected"; ?>>Court 1</option>
                      <option value="Court 2" <?php if ($prefillCourt == "Court 2") echo "selected"; ?>>Court 2</option>
                      <option value="Court 3" <?php if ($prefillCourt == "Court 3") echo "selected"; ?>>Court 3</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="bdate" class="form-control" value="<?php echo $prefillDate; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Time Slot</label>
                    <select name="tslot" class="form-select">
                      <option value="10:00 AM - 12:00 PM">10:00 AM - 12:00 PM</option>
                      <option value="01:00 PM - 03:00 PM">01:00 PM - 03:00 PM</option>
                      <option value="03:00 PM - 05:00 PM">03:00 PM - 05:00 PM</option>
                    </select>
                  </div>
                  <div class="mb-3" id="rentalBox">
                    <label class="form-label">Rental Gear</label>
                    <select name="rental" id="rental" class="form-select">
                      <option value="None">None</option>
                      <option value="Paddle & Balls Set">Paddle Balls Set</option>
                      <option value="4 Paddles Pack">4 Paddles Pack</option>
                    </select>
                  </div>
                  <button type="submit" name="submit_rental" class="btn btn-warning fw-bold w-100">Confirm Booking</button>
                </form>
              </div>

              <div class="tab-pane fade" id="openplay-pane" role="tabpanel">
                <form method="post" action="rental.php?user=<?php echo $user; ?>">
                  <div class="mb-3">
                    <label class="form-label">Select Open Play Session</label>
                    <select name="session_id" class="form-select" required>
                      <?php if (count($sessionsList) > 0) { ?>
                        <?php foreach ($sessionsList as $s) { ?>
                          <option value="<?php echo (int)$s["SessionID"]; ?>">
                            <?php echo $s["Title"] . " — " . $s["ScheduleDate"] . " (" . $s["TimeSlot"] . ")"; ?>
                          </option>
                        <?php } ?>
                      <?php } else { ?>
                        <option value="" disabled selected>No open play sessions available yet</option>
                      <?php } ?>
                    </select>
                  </div>
                  <button type="submit" name="submit_open_play" class="btn btn-warning fw-bold w-100" <?php if (count($sessionsList) == 0) echo "disabled"; ?>>Join Open Play</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-5">
          <div class="card bg-dark text-white border-secondary p-4 rounded-4">
            <h5 class="fw-bold text-warning mb-3">Available Courts Slots</h5>
            <form method="get" action="rental.php" class="row g-2 align-items-end mb-3">
              <input type="hidden" name="user" value="<?php echo $user; ?>">
              <div class="col-8">
                <label class="form-label small mb-1">Check Date</label>
                <input type="date" name="check_date" class="form-control form-control-sm" value="<?php echo $checkDate; ?>">
              </div>
              <div class="col-4">
                <button type="submit" class="btn btn-outline-warning btn-sm fw-bold w-100">Check</button>
              </div>
            </form>

            <div class="d-flex gap-3 small mb-2">
              <span class="d-inline-flex align-items-center gap-1">
                <span style="display: inline-block; width: 12px; height: 12px; background-color: #22c55e; border-radius: 2px;"></span>
                Available
              </span>
              <span class="d-inline-flex align-items-center gap-1">
                <span style="display: inline-block; width: 12px; height: 12px; background-color: #ef4444; border-radius: 2px;"></span>
                Not Available
              </span>
            </div>

            <?php foreach ($courtsList as $cName) { ?>
              <div class="border-top border-secondary pt-3 mt-2">
                <div class="fw-bold mb-2"><?php echo $cName; ?></div>
                <?php foreach ($slotsList as $slotLabel) {
                    $status = $bookedMap[$cName][$slotLabel] ?? "Available";
                    $isAvailable = ($status === "Available");
                    $squareColor = $isAvailable ? "#22c55e" : "#ef4444";
                    $textClass = $isAvailable ? "text-success" : "text-danger";
                    $displayStatus = $isAvailable ? "Available" : "Not Available (" . $status . ")";
                ?>
                  <div class="d-flex justify-content-between align-items-center small py-1">
                    <span><?php echo $slotLabel; ?></span>
                    <span class="d-inline-flex align-items-center gap-1 fw-semibold <?php echo $textClass; ?>">
                      <span style="display: inline-block; width: 11px; height: 11px; background-color: <?php echo $squareColor; ?>; border-radius: 2px;"></span>
                      <?php echo $displayStatus; ?>
                    </span>
                  </div>
                <?php } ?>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>