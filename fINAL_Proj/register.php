<?php
$serverName = "LAPTOP-IPDOVT5F\SQLEXPRESS01";
$connectionOptions = [
    "Database" => "DLSU",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn == false) {
    die(print_r(sqlsrv_errors(), true));
}

$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rname = trim($_POST["reg_name"] ?? "");
    $remail = trim($_POST["reg_email"] ?? "");
    $rpass = $_POST["reg_pass"] ?? "";
    $rmessage = trim($_POST["reg_message"] ?? "");

    if ($rname === "" || $remail === "" || $rpass === "") {
        $errorMsg = "Please fill out your username, email, and password.";
    } else {
        $safeName = $rname;
        $safeEmail = $remail;
        $safePass = $rpass;
        $role = ($rpass === "admin") ? "admin" : "user";

        $checkSql = "SELECT TOP 1 Username FROM Accountinfo WHERE Email = '$safeEmail' OR Username = '$safeName'";
        $checkRes = sqlsrv_query($conn, $checkSql);
        if ($checkRes === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        if (sqlsrv_fetch_array($checkRes, SQLSRV_FETCH_ASSOC)) {
            $errorMsg = "That email or username is already registered.";
        } else {
            $sql1 = "INSERT INTO Accountinfo(Email, Password, Username, Role) VALUES('$safeEmail', '$safePass', '$safeName', '$role')";
            $res1 = sqlsrv_query($conn, $sql1);
            if ($res1 === false) {
                die(print_r(sqlsrv_errors(), true));
            }

            $idSql = "SELECT TOP 1 UserID FROM Accountinfo WHERE Username = '$safeName' ORDER BY UserID DESC";
            $idRes = sqlsrv_query($conn, $idSql);
            if ($idRes === false) {
                die(print_r(sqlsrv_errors(), true));
            }
            $idRow = sqlsrv_fetch_array($idRes, SQLSRV_FETCH_ASSOC);
            $userId = $idRow["UserID"] ?? null;

            if ($userId === null) {
                die("Could not retrieve UserID for UserProfiles.");
            }

            $sql2 = "INSERT INTO UserProfiles(UserID, Username, FullName, Avatar, PreferredSports, SkillLevel) VALUES($userId, '$safeName', '$safeName', '', 'Pickleball', 'Intermediate')";
            $res2 = sqlsrv_query($conn, $sql2);
            if ($res2 === false) {
                die(print_r(sqlsrv_errors(), true));
            }

            if ($role === "admin") {
                header("Location: admin.php?user=" . $rname);
            } else {
                header("Location: user.php?user=" . $rname);
            }
            exit();
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Ziara Court</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="2Finalproj.css">
  </head>
  <body class="bg-dark text-white">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
          <div class="card bg-dark text-white border-secondary p-4 rounded-4">
            <div class="card-body">
              <h3 class="card-title text-center fw-bold mb-4">Register</h3>

              <?php if ($errorMsg != "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errorMsg); ?></div>
              <?php } ?>

              <form method="post" action="register.php">
                <div class="mb-3">
                  <label for="studentName" class="form-label">Full Name / Username</label>
                  <input type="text" class="form-control" id="studentName" name="reg_name" placeholder="Alex Morgan" required>
                </div>
                <div class="mb-3">
                  <label for="studentEmail" class="form-label">Email Address</label>
                  <input type="email" class="form-control" id="studentEmail" name="reg_email" placeholder="alex@example.com" required>
                </div>
                <div class="mb-3">
                  <label for="regPass" class="form-label">Password</label>
                  <input type="password" class="form-control" id="regPass" name="reg_pass" placeholder="Create password" required>
                </div>
                <div class="mb-3">
                  <label for="messageText" class="form-label">Message</label>
                  <textarea class="form-control" id="messageText" name="reg_message" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-warning fw-bold w-100">Register</button>
              </form>

              <div class="text-center mt-3">
                <a href="2finalproj.html" class="text-light small me-3">Back to Home</a>
                <a href="login.html" class="text-warning small">Already have an account? Login</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>