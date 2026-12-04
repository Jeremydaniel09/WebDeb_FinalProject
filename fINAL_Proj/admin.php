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

if (isset($_POST["add_session"])) {
    $title = $_POST["title"];
    $date = $_POST["date"];
    $slot = $_POST["slot"];
    sqlsrv_query($conn, "INSERT INTO dbo.OpenPlaySessions(Title, ScheduleDate, TimeSlot) VALUES('$title', '$date', '$slot')");
}

if (isset($_POST["edit_session"])) {
    $sid = (int)$_POST["sid"];
    $title = $_POST["title"];
    $date = $_POST["date"];
    $slot = $_POST["slot"];
    sqlsrv_query($conn, "UPDATE dbo.OpenPlaySessions SET Title='$title', ScheduleDate='$date', TimeSlot='$slot' WHERE SessionID=$sid");
}

if (isset($_POST["del_session"])) {
    $sid = (int)$_POST["sid"];
    sqlsrv_query($conn, "DELETE FROM dbo.OpenPlaySessions WHERE SessionID=$sid");
}

if (isset($_POST["block_slot"])) {
    $court = $_POST["bcourt"];
    $bdate = $_POST["bdate"];
    $tslot = $_POST["btslot"];
    $reason = $_POST["reason"];
    $safeAdmin = $user;
    $details = "$court | $bdate | $tslot | Blocked ($reason)";

    $uid = 0;
    $uRes = sqlsrv_query($conn, "SELECT TOP 1 UserID FROM dbo.Accountinfo WHERE Username='$safeAdmin'");
    if ($uRes && ($uRow = sqlsrv_fetch_array($uRes, SQLSRV_FETCH_ASSOC))) {
        $uid = (int)$uRow["UserID"];
    }

    if ($uid > 0) {
        sqlsrv_query($conn, "INSERT INTO dbo.Bookings(UserID, Username, BookingType, Details) VALUES($uid, '$safeAdmin', 'Court Booking', '$details')");
    } else {
        sqlsrv_query($conn, "INSERT INTO dbo.Bookings(Username, BookingType, Details) VALUES('$safeAdmin', 'Court Booking', '$details')");
    }
}

if (isset($_POST["edit_booking"])) {
    $bid = (int)$_POST["bid"];
    $details = $_POST["details"];
    sqlsrv_query($conn, "UPDATE dbo.Bookings SET Details='$details' WHERE BookingID=$bid");
}

if (isset($_POST["del_booking"])) {
    $bid = (int)$_POST["bid"];
    sqlsrv_query($conn, "DELETE FROM dbo.Bookings WHERE BookingID=$bid");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Venue Manager - Ziara Court</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="2Finalproj.css">
  </head>
  <body class="bg-dark text-white">
    <nav class="navbar navbar-dark bg-black border-bottom border-secondary px-4">
      <span class="navbar-brand fw-bold text-warning">Ziara Court • Venue Manager</span>
      <div class="d-flex align-items-center gap-3">
        <span class="small"><?php echo $user; ?></span>
        <a href="login.html" class="btn btn-outline-warning btn-sm fw-bold">Log Out</a>
      </div>
    </nav>

    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card bg-dark text-white border-secondary p-4 rounded-4 mb-4">
            <h5 class="fw-bold text-warning mb-3">Create Schedule / Open Play</h5>
            <form method="post" action="admin.php?user=<?php echo $user; ?>">
              <div class="mb-3">
                <label class="form-label">Court / Session Name</label>
                <input type="text" name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Time Slot</label>
                <input type="text" name="slot" class="form-control" required>
              </div>
              <button type="submit" name="add_session" class="btn btn-warning fw-bold w-100">Add Schedule</button>
            </form>
          </div>

          <div class="card bg-dark text-white border-secondary p-4 rounded-4">
            <h5 class="fw-bold text-warning mb-3">Block Unavailable Hours</h5>
            <form method="post" action="admin.php?user=<?php echo $user; ?>">
              <div class="mb-3">
                <label class="form-label">Court</label>
                <select name="bcourt" class="form-select">
                  <option value="Court 1">Court 1</option>
                  <option value="Court 2">Court 2</option>
                  <option value="Court 3">Court 3</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="bdate" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Time Slot</label>
                <select name="btslot" class="form-select">
                  <option value="10:00 AM - 12:00 PM">10:00 AM - 12:00 PM</option>
                  <option value="01:00 PM - 03:00 PM">01:00 PM - 03:00 PM</option>
                  <option value="03:00 PM - 05:00 PM">03:00 PM - 05:00 PM</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Reason (Maintenance / Holiday)</label>
                <input type="text" name="reason" class="form-control" placeholder="Maintenance / Holiday" required>
              </div>
              <button type="submit" name="block_slot" class="btn btn-danger fw-bold w-100">Block Slot</button>
            </form>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card bg-dark text-white border-secondary p-4 rounded-4 mb-4">
            <h5 class="fw-bold mb-3">Manage Schedules &amp; Open Play Sessions</h5>
            <?php
            $resS = sqlsrv_query($conn, "SELECT * FROM dbo.OpenPlaySessions ORDER BY SessionID DESC");
            if ($resS) {
                while ($row = sqlsrv_fetch_array($resS, SQLSRV_FETCH_ASSOC)) {
            ?>
              <form method="post" action="admin.php?user=<?php echo $user; ?>" class="row g-2 align-items-center border-bottom border-secondary pb-2 mb-2">
                <input type="hidden" name="sid" value="<?php echo (int)$row["SessionID"]; ?>">
                <div class="col-md-4">
                  <input type="text" name="title" class="form-control form-control-sm" value="<?php echo $row["Title"]; ?>">
                </div>
                <div class="col-md-3">
                  <input type="text" name="date" class="form-control form-control-sm" value="<?php echo $row["ScheduleDate"]; ?>">
                </div>
                <div class="col-md-3">
                  <input type="text" name="slot" class="form-control form-control-sm" value="<?php echo $row["TimeSlot"]; ?>">
                </div>
                <div class="col-md-2 d-flex gap-1">
                  <button type="submit" name="edit_session" class="btn btn-sm btn-primary">Save</button>
                  <button type="submit" name="del_session" class="btn btn-sm btn-danger">X</button>
                </div>
              </form>
            <?php
                }
            }
            ?>
          </div>

          <div class="card bg-dark text-white border-secondary p-4 rounded-4">
            <h5 class="fw-bold mb-1">User Bookings</h5>
            <p class="small text-secondary mb-3">Click any booking row to edit its details or delete it.</p>
            <table class="table table-dark table-sm mb-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>User</th>
                  <th>Type</th>
                  <th>Details</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $resB = sqlsrv_query($conn, "SELECT * FROM dbo.Bookings ORDER BY BookingID DESC");
                if ($resB) {
                    while ($b = sqlsrv_fetch_array($resB, SQLSRV_FETCH_ASSOC)) {
                        $bid = (int)$b["BookingID"];
                ?>
                  <tr onclick="toggleBookingRow(<?php echo $bid; ?>)" style="cursor: pointer;">
                    <td><?php echo $bid; ?></td>
                    <td><?php echo $b["Username"]; ?></td>
                    <td><?php echo $b["BookingType"]; ?></td>
                    <td><?php echo $b["Details"]; ?></td>
                  </tr>
                  <tr id="edit-row-<?php echo $bid; ?>" style="display: none;">
                    <td colspan="4" class="bg-black">
                      <form method="post" action="admin.php?user=<?php echo $user; ?>" class="row g-2 align-items-center py-1">
                        <input type="hidden" name="bid" value="<?php echo $bid; ?>">
                        <div class="col-auto">
                          <span class="small text-warning fw-bold">#<?php echo $bid; ?></span>
                        </div>
                        <div class="col-auto">
                          <span class="small"><?php echo $b["Username"]; ?></span>
                        </div>
                        <div class="col-auto">
                          <span class="small text-info"><?php echo $b["BookingType"]; ?></span>
                        </div>
                        <div class="col">
                          <input type="text" name="details" class="form-control form-control-sm" value="<?php echo $b["Details"]; ?>" required>
                        </div>
                        <div class="col-auto d-flex gap-1">
                          <button type="submit" name="edit_booking" class="btn btn-sm btn-primary">Save</button>
                          <button type="submit" name="del_booking" class="btn btn-sm btn-danger">X</button>
                        </div>
                      </form>
                    </td>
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

    <script>
      function toggleBookingRow(bid) {
        var row = document.getElementById("edit-row-" + bid);
        if (!row) return;
        row.style.display = (row.style.display === "none" || row.style.display === "") ? "table-row" : "none";
      }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>