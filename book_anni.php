
<?php
include("Database/connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid anniversary package ID");
}

if (isset($_POST['submit'])) {

    // Get the selected anniversary package
    $stmt = mysqli_prepare(
        $con,
        "SELECT id, img, nm, price FROM anniversary WHERE id = ?"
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

        // Clear previous temporary cart item
        mysqli_query($con, "TRUNCATE TABLE temp");

        // IMPORTANT: Do not delete from booking table

        // Add selected package to temporary cart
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
        echo "<script>alert('Anniversary package not found');</script>";
    }
}

include("header.php");

// Display anniversary package
$stmt = mysqli_prepare(
    $con,
    "SELECT id, img, nm, price FROM anniversary WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while ($q = mysqli_fetch_assoc($result)) {
?>

<!-- Modal -->
<div role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <a href="gallery.php">BACK TO ANNIVERSARY</a>
            </div>

            <form method="post">
                <div class="modal-body">

                    <img
                        src="images/<?php echo htmlspecialchars($q['img']); ?>"
                        alt="Anniversary package"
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
