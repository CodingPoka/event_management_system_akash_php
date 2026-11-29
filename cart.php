
<?php
include('Database/connect.php');
include('session.php');

// Get temporary cart items
$q = mysqli_query($con, "SELECT * FROM temp");

$cartItems = [];

while ($f = mysqli_fetch_assoc($q)) {
    $cartItems[] = $f;
}

// Handle booking form
if (isset($_POST['submit'])) {

    $customerName = trim($_POST['nm'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mo'] ?? '');
    $eventDate = $_POST['date'] ?? '';

    // Validate customer information
    if (
        $customerName === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $mobile === '' ||
        $eventDate === ''
    ) {
        $errorMessage = "Please enter valid booking information.";
    } elseif (empty($cartItems)) {
        $errorMessage = "Your cart is empty. Please select an event first.";
    } else {

        $bookingSuccess = true;
        $loggedUser = $_SESSION['uname'] ?? '';

        // Insert each temporary cart item into booking
        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO booking
            (unm, nm, email, mo, theme, thm_nm, price, date)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        foreach ($cartItems as $item) {

            $eventImage = $item['img'];
            $themeName = $item['nm'];
            $price = $item['price'];

            mysqli_stmt_bind_param(
                $stmt,
                "sssissds",
                $loggedUser,
                $customerName,
                $email,
                $mobile,
                $eventImage,
                $themeName,
                $price,
                $eventDate
            );

            if (!mysqli_stmt_execute($stmt)) {
                $bookingSuccess = false;
                $errorMessage = "Booking failed. Please try again.";
                break;
            }
        }

        mysqli_stmt_close($stmt);

        if ($bookingSuccess) {

            // Clear temporary cart after successful booking
            mysqli_query($con, "TRUNCATE TABLE temp");

            echo "<script>
                alert('Your event is booked successfully!');
                window.location.href = 'index.php';
            </script>";

            exit;
        }
    }
}

include("header.php");
?>

<div class="codes">
    <div class="container">

        <h3 class="w3ls-hdg" align="center">BOOKING</h3>

        <div class="grid_3 grid_4">
            <div class="tab-content">
                <div class="tab-pane active" id="horizontal-form">

                <?php if (isset($errorMessage)) { ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                <?php } ?>

                <?php if (empty($cartItems)) { ?>

                    <p>Your cart is empty. Please select an event first.</p>

                    <a href="gallery.php" class="btn">
                        Browse Events
                    </a>

                <?php } else { ?>

                    <?php
                    // Display the first cart item
                    $row = $cartItems[0];
                    ?>

                    <form
                        class="form-horizontal"
                        action=""
                        method="post"
                    >

                        <!-- Customer Name -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Name
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    name="nm"
                                    pattern="[A-Za-z\s]{2,30}"
                                    title="Only letters and spaces"
                                    placeholder="Name"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Email
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="email"
                                    class="form-control1 input-sm"
                                    name="email"
                                    placeholder="Email"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Mobile Number -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Mobile no
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1 input-sm"
                                    name="mo"
                                    pattern="[0-9]{10}"
                                    title="Enter a 10-digit mobile number"
                                    maxlength="10"
                                    placeholder="Mobile no"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Theme Image -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Your Theme:
                            </label>

                            <div class="col-sm-8">
                                <img
                                    src="images/<?php echo htmlspecialchars($row['img']); ?>"
                                    height="200"
                                    width="300"
                                    alt="Selected event theme"
                                >
                            </div>
                        </div>

                        <!-- Theme Name -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Theme Name:
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    value="<?php echo htmlspecialchars($row['nm']); ?>"
                                    disabled
                                >
                            </div>
                        </div>

                        <!-- Theme Price -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Theme Price:
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    value="<?php echo htmlspecialchars($row['price']); ?>"
                                    disabled
                                >
                            </div>
                        </div>

                        <!-- Event Date -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Event Date
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="date"
                                    class="form-control1 input-sm"
                                    name="date"
                                    min="<?php echo date('Y-m-d'); ?>"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Book Button -->
                        <div class="contact-w3form" align="center">
                            <input
                                type="submit"
                                name="submit"
                                class="btn"
                                value="BOOK"
                            >
                        </div>

                    </form>

                <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("footer.php");
?>
