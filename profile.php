<?php
session_start();
if (!isset($_SESSION["user"])) {
    die("No user data found.");
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow border-0 rounded-4 text-center">
                <div class="p-4">
                    <img src="uploads/<?php echo $_SESSION['user']['image']; ?>"
                        class="rounded-circle border shadow"
                        alt="Profile Image"
                        width="150"
                        height="150"
                      
                </div>

                <div class="card-body">
                    <h4 class="card-title fw-bold">
                        <?php echo $_SESSION['user']['name']; ?>
                    </h4>

                    <p class="text-muted mb-3">
                        <?php echo $_SESSION['user']['email']; ?>
                    </p>

                
                </div>
            </div>

        </div>
    </div>
</div>
</body>

</html>