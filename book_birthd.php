
<?php
include('Database/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid birthday package ID.");
}

// Get the selected birthday package
$stmt = mysqli_prepare(
    $con,
    "SELECT * FROM birthday WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$birthday = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$birthday) {
    die("Birthday package not found.");
}

// Handle BOOK NOW
if (isset($_POST['submit'])) {

    $birthday_id = (int)$birthday['id'];
    $image = $birthday['img'];
    $name = $birthday['nm'];
    $price = $birthday['price'];

    // Clear previous temporary cart data
    mysqli_query($con, "TRUNCATE TABLE temp");

    // Add selected birthday package to temp table
    $insert = mysqli_prepare(
        $con,
        "INSERT INTO temp (id, img, nm, price)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $insert,
        "issd",
        $birthday_id,
        $image,
        $name,
        $price
    );

    if (mysqli_stmt_execute($insert)) {

        mysqli_stmt_close($insert);

        header("Location: cart.php");
        exit;

    } else {

        echo "Error adding package: " . mysqli_error($con);
    }
}

include("header.php");
?>

<!-- Birthday Package Details -->

<div role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <a href="gallery.php">BACK TO BIRTHDAY</a>
            </div>

            <form method="post">

                <div class="modal-body">

                    <img
                        src="images/<?php echo htmlspecialchars($birthday['img']); ?>"
                        alt="Birthday Image"
                        height="300"
                        width="545"
                    >

                    <p>
                        <br>

                        Name:
                        <?php echo htmlspecialchars($birthday['nm']); ?>

                        <br>

                        Price:
                        <?php echo htmlspecialchars($birthday['price']); ?>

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
include("footer.php");
?>
