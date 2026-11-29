
<?php
    include_once("Database/connect.php");

    if (isset($_POST['submit'])) {

        session_start();

        $uname = trim($_POST['unm']);
        $pswd  = $_POST['pswd'];

        // Check whether username exists
        $query = mysqli_prepare(
            $con,
            "SELECT unm, pswd FROM login WHERE unm = ?"
        );

        mysqli_stmt_bind_param($query, "s", $uname);
        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        if ($row = mysqli_fetch_assoc($result)) {

            // Verify entered password against stored password hash
            if (password_verify($pswd, $row['pswd'])) {

                $_SESSION['uname'] = $row['unm'];

                echo "<script>
                    alert('Login successful!');
                    window.location.assign('index.php');
                </script>";

                exit();

            } else {

                echo "<script>
                    alert('Incorrect password. Please try again.');
                </script>";

            }

        } else {

            echo "<script>
                alert('Username does not exist.');
            </script>";

        }
    }

    include_once("header.php");
?>

<div class="banner about-bnr">
    <div class="container">
    </div>
</div>

<div class="codes">
    <div class="container">

        <h2 class="w3ls-hdg" align="center">User Login</h2>

        <div class="grid_3 grid_4">
            <div class="tab-content">
                <div class="tab-pane active" id="horizontal-form">

                    <form class="form-horizontal" action="" method="post">

                        <!-- Username -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                User Name
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    name="unm"
                                    id="focusedinput"
                                    placeholder="User Name"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Password
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="password"
                                    class="form-control1"
                                    name="pswd"
                                    id="inputPassword"
                                    placeholder="Password"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="contact-w3form" align="center">
                            <input
                                type="submit"
                                name="submit"
                                value="SEND"
                            >
                        </div>

                    </form>

                    <br>

                    <div align="center">
                        <h5>
                            Not an account?
                            <a href="registration.php">Registration Here</a>
                        </h5>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php
    include_once("footer.php");
?>
