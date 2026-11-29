<?php
include_once("Database/connect.php");
include_once("session.php");
include_once("header.php");

$uname = $_SESSION['uname'];

// Get the user's registered email and name so we can also match any older bookings made before username tracking
$userEmail = '';
$userName  = '';
$userStmt  = mysqli_prepare($con, "SELECT nm, email FROM registration WHERE unm = ? LIMIT 1");
if ($userStmt) {
    mysqli_stmt_bind_param($userStmt, "s", $uname);
    mysqli_stmt_execute($userStmt);
    $userRes = mysqli_stmt_get_result($userStmt);
    if ($userRow = mysqli_fetch_assoc($userRes)) {
        $userEmail = $userRow['email'];
        $userName  = $userRow['nm'];
    }
    mysqli_stmt_close($userStmt);
}

// Fetch bookings belonging to the logged-in user
$bookings = [];
$checkCol = mysqli_query($con, "SHOW COLUMNS FROM booking LIKE 'unm'");
$hasUnmColumn = ($checkCol && mysqli_num_rows($checkCol) > 0);

if ($hasUnmColumn) {
    $stmt = mysqli_prepare(
        $con,
        "SELECT id, nm, email, mo, theme, thm_nm, price, date
         FROM booking
         WHERE unm = ?
            OR (email != '' AND email = ?)
            OR ((unm IS NULL OR unm = '') AND nm = ?)
         ORDER BY id DESC"
    );
    mysqli_stmt_bind_param($stmt, "sss", $uname, $userEmail, $uname);
} else {
    $stmt = mysqli_prepare(
        $con,
        "SELECT id, nm, email, mo, theme, thm_nm, price, date
         FROM booking
         WHERE (email != '' AND email = ?)
            OR nm = ?
            OR nm = ?
         ORDER BY id DESC"
    );
    mysqli_stmt_bind_param($stmt, "sss", $userEmail, $uname, $userName);
}

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>

<div class="banner about-bnr">
    <div class="container">
    </div>
</div>

<div class="codes">
    <div class="container">
        <h3 class="w3ls-hdg" align="center">MY BOOKING HISTORY</h3>

        <div class="grid_3 grid_5"><br/>
            <?php if (empty($bookings)) { ?>
                <div align="center">
                    <p>You have no bookings yet.</p>
                    <br>
                    <a href="gallery.php"><button class="btn default">BOOK YOUR EVENT</button></a>
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b) { ?>
                                <tr>
                                    <td><span class="badge"><?php echo htmlspecialchars($b['id']); ?></span></td>
                                    <td><?php echo htmlspecialchars($b['nm']); ?></td>
                                    <td><?php echo htmlspecialchars($b['email']); ?></td>
                                    <td><?php echo htmlspecialchars($b['mo']); ?></td>
                                    <td>
                                        <img
                                            src="images/<?php echo htmlspecialchars($b['theme']); ?>"
                                            height="120"
                                            width="180"
                                            alt="<?php echo htmlspecialchars($b['thm_nm']); ?>"
                                        >
                                    </td>
                                    <td><?php echo htmlspecialchars($b['thm_nm']); ?></td>
                                    <td><?php echo htmlspecialchars($b['price']); ?></td>
                                    <td><?php echo htmlspecialchars($b['date']); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
include_once("footer.php");
?>
