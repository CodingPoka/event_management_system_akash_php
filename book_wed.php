
<?php
include('Database/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid wedding package ID.");
}

// Handle booking request
if (isset($_POST['submit'])) {

    // Get selected wedding package
    $stmt = mysqli_prepare($con, "SELECT * FROM wedding WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $q = mysqli_fetch_assoc($result);

    if ($q) {

        $wedding_id = $q['id'];
        $image = $q['img'];
        $name = $q['nm'];
        $price = $q['price'];

        // Clear previous temporary cart data
        mysqli_query($con, "TRUNCATE TABLE temp");

        // Insert selected wedding package into temp table
        $insert = mysqli_prepare(
            $con,
            "INSERT INTO temp (id, img, nm, price) VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $insert,
            "issd",
            $wedding_id,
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
        echo "<script>alert('Wedding package not found');</script>";
    }
}

// Get wedding package for display
$stmt = mysqli_prepare($con, "SELECT * FROM wedding WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$wedding = mysqli_fetch_assoc($result);

include("header.php");

if (!$wedding) {
    echo "<p>Wedding package not found.</p>";
} else {
?>

<!-- Modal -->
<div role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <a href="gallery.php">BACK TO WEDDING</a>
            </div>

            <form method="post">

                <div class="modal-body">

                    <img
                        src="images/<?php echo htmlspecialchars($wedding['img']); ?>"
                        alt="Wedding Image"
                        height="300"
                        width="545"
                    >

                    <p>
                        <br>
                        <?php echo "Name : " . htmlspecialchars($wedding['nm']); ?>
                        <br>

                        <?php echo "Price : " . htmlspecialchars($wedding['price']); ?>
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
