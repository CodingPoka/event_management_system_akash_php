
<?php
include("Database/connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid event ID");
}

if (isset($_POST['submit'])) {

    // Get selected event package
    $stmt = mysqli_prepare(
        $con,
        "SELECT id, img, nm, price FROM otherevent WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $q = mysqli_fetch_assoc($result);

    if ($q) {
        $id = $q['id'];
        $image = $q['img'];
        $name = $q['nm'];
        $price = $q['price'];

        // Clear temporary cart
        mysqli_query($con, "TRUNCATE TABLE temp");

        // Do not delete customer bookings!

        // Insert selected package into temp
        $insert = mysqli_prepare(
            $con,
            "INSERT INTO temp (id, img, nm, price) VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $insert,
            "issd",
            $id,
            $image,
            $name,
            $price
        );

        if (mysqli_stmt_execute($insert)) {
            header("Location: cart.php");
            exit;
        } else {
            echo "<script>alert('Not added to cart');</script>";
        }

    } else {
        echo "<script>alert('Event package not found');</script>";
    }
}

include("header.php");

// Display selected event
$stmt = mysqli_prepare(
    $con,
    "SELECT id, img, nm, price FROM otherevent WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while ($q = mysqli_fetch_assoc($result)) {
?>

<div role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <a href="gallery.php">BACK TO ENTERTAINMENT</a>
            </div>

            <form method="post">
                <div class="modal-body">

                    <img
                        src="images/<?php echo htmlspecialchars($q['img']); ?>"
                        alt="Entertainment event"
                        height="300"
                        width="545"
                    >

                    <p>
                        <br>
                        Name:
                        <?php echo htmlspecialchars($q['nm']); ?>
                        <br>

                        Price:
                        <?php echo htmlspecialchars($q['price']); ?>
                        <br>

                        <input
                            type="submit"
                            name="submit"
                            value="BOOK NOW"
                            class="btn my"
                        >
                    </p>

                </div>
            </form>

        </div>
    </div>
</div>

<br><br><br>

<?php
}

include("footer.php");
?>
