
<?php
    include_once("header.php");
    include_once("Database/connect.php");

    @session_start();

    if (isset($_POST['submit'])) {

        $name  = trim($_POST['nm']);
        $surnm = trim($_POST['surnm']);
        $unm   = trim($_POST['unm']);
        $email = trim($_POST['email']);
        $pswd  = $_POST['pswd'];
        $mo    = trim($_POST['mo']);
        $adrs  = trim($_POST['adrs']);

        // Check whether username already exists
        $checkQuery = mysqli_prepare(
            $con,
            "SELECT id FROM registration WHERE unm = ?"
        );

        mysqli_stmt_bind_param($checkQuery, "s", $unm);
        mysqli_stmt_execute($checkQuery);
        $checkResult = mysqli_stmt_get_result($checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {

            echo "<script>alert('Username already exists');</script>";

        } else {

            // Hash password before storing it
            $hashedPassword = password_hash($pswd, PASSWORD_DEFAULT);

            // Insert registration information
            $insertQuery = mysqli_prepare(
                $con,
                "INSERT INTO registration
                (id, nm, surnm, unm, email, pswd, mo, gen, adrs)
                VALUES (NULL, ?, ?, ?, ?, ?, ?, 0, ?)"
            );

            mysqli_stmt_bind_param(
                $insertQuery,
                "sssssss",
                $name,
                $surnm,
                $unm,
                $email,
                $hashedPassword,
                $mo,
                $adrs
            );

            if (mysqli_stmt_execute($insertQuery)) {

                // Insert login information
                $loginQuery = mysqli_prepare(
                    $con,
                    "INSERT INTO login (id, unm, pswd) VALUES (NULL, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $loginQuery,
                    "ss",
                    $unm,
                    $hashedPassword
                );

                if (mysqli_stmt_execute($loginQuery)) {

                    echo "<script>
                        alert('Registration successful! Please login to your account.');
                        window.location.assign('login.php');
                    </script>";

                } else {

                    echo "<script>alert('Registration completed, but login account creation failed. Please contact the administrator.');</script>";

                }

            } else {

                echo "<script>alert('Registration failed. Please try again.');</script>";

            }
        }
    }
?>

<div class="banner about-bnr">
    <div class="container">
    </div>
</div>

<div class="codes">
    <div class="container">

        <h2 class="w3ls-hdg" align="center">Registration Form</h2>

        <div class="grid_3 grid_4">
            <div class="tab-content">
                <div class="tab-pane active" id="horizontal-form">

                    <form
                        class="form-horizontal"
                        action=""
                        method="post"
                        name="reg"
                    >

                        <!-- Name -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Name
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    pattern="[A-Za-z\s]{2,30}"
                                    title="Only letters are allowed for name"
                                    name="nm"
                                    placeholder="Name"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Surname -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Surname
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="text"
                                    class="form-control1"
                                    name="surnm"
                                    pattern="[A-Za-z\s]{2,30}"
                                    title="Only letters are allowed for surname"
                                    placeholder="Surname"
                                    required
                                >
                            </div>
                        </div>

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
                                    placeholder="User Name"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label label-input-sm">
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
                                    pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                    title="Password must contain at least one number, one uppercase letter, one lowercase letter, and at least 8 characters."
                                    placeholder="Password"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Mobile Number -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label label-input-sm">
                                Mobile no
                            </label>

                            <div class="col-sm-8">
                                <input
                                    type="tel"
                                    class="form-control1 input-sm"
                                    name="mo"
                                    placeholder="Mobile no"
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    inputmode="numeric"
                                    title="Please enter exactly 10 digits"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                Address
                            </label>

                            <div class="col-sm-8">
                                <textarea
                                    name="adrs"
                                    cols="50"
                                    rows="4"
                                    class="form-control1"
                                    placeholder="Address"
                                    required
                                ></textarea>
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

                </div>
            </div>
        </div>

    </div>
</div>

<?php
    include_once("footer.php");
?>
