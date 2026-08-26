<?php
include("login.php");   // $connection should be defined here
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Kindify</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<header>
    <div class="logo">Kind<b style="color: #06C167;">ify</b></div>
    <div class="hamburger">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </div>
    <nav class="nav-bar">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html" >About</a></li>
            <li><a href="contact.html"  >Contact</a></li>
            <li><a href="profile.php" class="active">Profile</a></li>
        </ul>
    </nav>
</header>

<script>
    let hamburger = document.querySelector(".hamburger");
    hamburger.onclick = function() {
        let navBar = document.querySelector(".nav-bar");
        navBar.classList.toggle("active");
    }
</script>

<div class="profile">
    <section class="cover"></section>

    <div class="profilebox">
        <p class="heading" style="text-align:left; font-size:30px;">
            <img src="user.png" alt="Profile" style="width:40px; height:25px; padding-right:10px; position:relative;">
            Profile
        </p>

        <div class="info" style="padding-left:10px;">
            <p>Name : <?php echo htmlspecialchars($_SESSION['name']); ?></p><br>
            <p>Email : <?php echo htmlspecialchars($_SESSION['email']); ?></p><br>
            <p>Gender : <?php echo htmlspecialchars($_SESSION['gender']); ?></p><br>
            <a href="edit_profile.php" style="float:left; margin-top:6px; border-radius:5px; background-color:#06C167; color:white; padding:5px 10px;">Edit</a>
        </div>

        <br><br><hr><br>

        <p class="heading">Your Donations</p>

        <div class="table-container">
            <div class="table-wrapper">
                <table class="table" border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Food</th>
                            <th>Quantity</th>
                            <th>Date/Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $email = $_SESSION['email'];
                        $query = "SELECT * FROM food_donations WHERE email='$email'";
                        $result = mysqli_query($connection, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>".htmlspecialchars($row['food'])."</td>
                                        <td>".htmlspecialchars($row['quantity'])."</td>
                                        <td>".htmlspecialchars($row['date'])."</td>
                                        <td>".htmlspecialchars($row['status'])."</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;'>No donations found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
