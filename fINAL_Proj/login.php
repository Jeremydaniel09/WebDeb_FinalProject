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

$email = $_POST["email"];
$pass = $_POST["password"];

$sql = "SELECT * FROM Accountinfo WHERE Email='$email' AND Password='$pass'";
$result = sqlsrv_query($conn, $sql);
if ($result === false)
    die(print_r(sqlsrv_errors(), true));

$row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

if ($row) {
    $userId = (int)$row["UserID"];
    $rawUsername = str_replace("'", "''", $row["Username"]);

    $checkSql = "SELECT ProfileID FROM dbo.UserProfiles WHERE UserID = $userId";
    $checkResult = sqlsrv_query($conn, $checkSql);
    if ($checkResult === false)
        die(print_r(sqlsrv_errors(), true));

    $existingProfile = sqlsrv_fetch_array($checkResult, SQLSRV_FETCH_ASSOC);

    if (!$existingProfile) {
        $insertSql = "INSERT INTO dbo.UserProfiles (UserID, Username, FullName, Avatar, PreferredSports, SkillLevel) VALUES ($userId, '$rawUsername', '$rawUsername', 'avatars/default.png', 'Pickleball', 'Beginner')";
        $insertResult = sqlsrv_query($conn, $insertSql);
        if ($insertResult === false)
            die(print_r(sqlsrv_errors(), true));
    }

    $uname = urlencode($row["Username"]);
    $role = strtolower(trim($row["Role"]));

    if ($role == "admin") {
        header("Location: admin.php?user=$uname");
    } else {
        header("Location: user.php?user=$uname");
    }
} else {
    echo "Invalid email or password.";
}
?>