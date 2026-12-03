<?php
//variables for the database detail
$serverName="LAPTOP-IPDOVT5F\SQLEXPRESS01";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"", 
    "PWD"=>""
];
$conn = sqlsrv_connect($serverName, $connectionOptions); 
if ($conn == false) 
    die(print_r(sqlsrv_errors(), true)); 

// Only run when the form is submitted to prevent errors on page load
if (isset($_POST['finalsubmit'])) {

    // Collect variables from $_POST
    $fullName = $_POST["full_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];
    $preferredSports = $_POST["preferred_sports"];
    $skillLevel = $_POST["skill_level"];

    $venueName = $_POST["venue_name"];
    $location = $_POST["location"];
    $operatingHours = $_POST["operating_hours"];

    $courtName = $_POST["court_name"];
    $sportType = $_POST["sport_type"];
    $hourlyRate = $_POST["hourly_rate"];
    $courtStatus = $_POST["court_status"];

    $bookingDate = $_POST["booking_date"];
    $startTime = $_POST["start_time"];
    $endTime = $_POST["end_time"];
    $totalAmount = $_POST["total_amount"];
    $paymentMethod = $_POST["payment_method"];
    $receiptCode = $_POST["receipt_code"];

    $sessionTitle = $_POST["session_title"];
    $sessionDate = $_POST["session_date"];
    $sessionStart = $_POST["session_start"];
    $sessionEnd = $_POST["session_end"];
    $maxSlots = $_POST["max_slots"];
    $pricePerSlot = $_POST["price_per_slot"];
    $skillBracket = $_POST["skill_bracket"];

    $slotsReserved = $_POST["slots_reserved"];
    $guestNames = $_POST["guest_names"];

    // Insert into Users
    $sqlUser = "INSERT INTO Users (full_name, email, password_hash, role, preferred_sports, skill_level)
                VALUES ('$fullName', '$email', '$password', '$role', '$preferredSports', '$skillLevel')";
    $resUser = sqlsrv_query($conn, $sqlUser);
    if ($resUser === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $sqlUserId = "SELECT MAX(user_id) AS USER_ID FROM Users";
    $resUserId = sqlsrv_query($conn, $sqlUserId);
    $userRow = sqlsrv_fetch_array($resUserId, SQLSRV_FETCH_ASSOC);
    $userId = $userRow['USER_ID'];

    // Handle avatar upload
    $desti = "uploads/";
    $avatarPath = "";
    if (!empty($_FILES['avatar_file']['name'])) {
        $filename = basename($_FILES['avatar_file']['name']);
        $targetfilepath = $desti . $filename;
        $allowfile = array('jpg', 'jpeg', 'png', 'pdf');
        $filetype = pathinfo($targetfilepath, PATHINFO_EXTENSION);

        if (in_array(strtolower($filetype), $allowfile)) {
            $finalfolder = move_uploaded_file($_FILES['avatar_file']['tmp_name'], $targetfilepath);
            if ($finalfolder) {
                $avatarPath = $targetfilepath;
                $sqlAvatar = "UPDATE Users SET avatar_url = '$avatarPath' WHERE user_id = $userId";
                sqlsrv_query($conn, $sqlAvatar);
            }
        }
    }

    // Insert into Venues
    $sqlVenue = "INSERT INTO Venues (manager_id, name, location, operating_hours)
                 VALUES ($userId, '$venueName', '$location', '$operatingHours')";
    $resVenue = sqlsrv_query($conn, $sqlVenue);
    if ($resVenue === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $sqlVenueId = "SELECT MAX(venue_id) AS VENUE_ID FROM Venues";
    $resVenueId = sqlsrv_query($conn, $sqlVenueId);
    $venueRow = sqlsrv_fetch_array($resVenueId, SQLSRV_FETCH_ASSOC);
    $venueId = $venueRow['VENUE_ID'];

    // Insert into Courts
    $sqlCourt = "INSERT INTO Courts (venue_id, court_name, sport_type, hourly_rate, status)
                 VALUES ($venueId, '$courtName', '$sportType', $hourlyRate, '$courtStatus')";
    $resCourt = sqlsrv_query($conn, $sqlCourt);
    if ($resCourt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $sqlCourtId = "SELECT MAX(court_id) AS COURT_ID FROM Courts";
    $resCourtId = sqlsrv_query($conn, $sqlCourtId);
    $courtRow = sqlsrv_fetch_array($resCourtId, SQLSRV_FETCH_ASSOC);
    $courtId = $courtRow['COURT_ID'];

    // Insert into Bookings
    $sqlBooking = "INSERT INTO Bookings (user_id, court_id, booking_date, start_time, end_time, total_amount, payment_method, status, receipt_code)
                   VALUES ($userId, $courtId, '$bookingDate', '$startTime', '$endTime', $totalAmount, '$paymentMethod', 'confirmed', '$receiptCode')";
    $resBooking = sqlsrv_query($conn, $sqlBooking);
    if ($resBooking === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Insert into OpenPlaySessions
    $sqlSession = "INSERT INTO OpenPlaySessions (venue_id, court_id, title, session_date, start_time, end_time, max_slots, price_per_slot, skill_bracket, status)
                   VALUES ($venueId, $courtId, '$sessionTitle', '$sessionDate', '$sessionStart', '$sessionEnd', $maxSlots, $pricePerSlot, '$skillBracket', 'open')";
    $resSession = sqlsrv_query($conn, $sqlSession);
    if ($resSession === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $sqlSessionId = "SELECT MAX(session_id) AS SESSION_ID FROM OpenPlaySessions";
    $resSessionId = sqlsrv_query($conn, $sqlSessionId);
    $sessionRow = sqlsrv_fetch_array($resSessionId, SQLSRV_FETCH_ASSOC);
    $sessionId = $sessionRow['SESSION_ID'];

    // Insert into OpenPlayRegistrations
    $regAmount = $slotsReserved * $pricePerSlot;
    $regReceipt = $receiptCode . "-OP";
    $sqlReg = "INSERT INTO OpenPlayRegistrations (session_id, user_id, slots_reserved, guest_names, amount_paid, receipt_code, status)
               VALUES ($sessionId, $userId, $slotsReserved, '$guestNames', $regAmount, '$regReceipt', 'registered')";
    $resReg = sqlsrv_query($conn, $sqlReg);

    if ($resUser && $resVenue && $resCourt && $resBooking && $resSession && $resReg) {
        header("Location: success2.php");
        exit();
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
}
?>