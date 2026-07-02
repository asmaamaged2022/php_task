<?php
session_start();

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link rel="stylesheet" href="css/bootstrap.css" />
</head>

<body>
  <div class="box w-25  mx-auto mt-5 p-3 border border-3 rounded-4 border-info">
    <h2 class="mb-5 mt-3 text-info text-center">User Registration</h2>

    <form action="process.php?id=105" method="post" enctype="multipart/form-data">
      <div class="row mb-3 align-items-center">
        <label for="name" class="col-sm-3 col-form-label">Name</label>

        <div class="col-sm-9 d-flex align-items-center">
          <input type="text" class="form-control" id="name" name="name" value="<?php echo $_SESSION['old']['name'] ?? ''; ?>" />
          <span class="text-danger ms-2 fs-4">*</span>
        </div>
        <?php
        if (isset($_SESSION['errors']['name'])) {
          echo '<div class="alert mt-2 alert-danger" role="alert">'
            . $_SESSION['errors']['name']
            . '</div>';
        }
        ?>
      </div>

      <div class="row mb-3 align-items-center">
        <label for="email" class="col-sm-3 col-form-label">Email</label>

        <div class="col-sm-9 d-flex align-items-center">
          <input type="email" class="form-control" id="email" name="email"value="<?php echo $_SESSION['old']['email'] ?? ''; ?>" />
          <span class="text-danger ms-2 fs-4">*</span>

        </div>
        <?php
        if (isset($_SESSION['errors']['email'])) {
          echo '<div class="alert mt-2 alert-danger" role="alert">'
            . $_SESSION['errors']['email']
            . '</div>';
        }
        ?>
      </div>

      <div class="row mb-3 align-items-center">
        <label for="language" class="col-sm-3 col-form-label">Language</label>

        <div class="col-sm-9 d-flex align-items-center">
          <select class="form-select" id="language" name="lang">
            <option value="" <?= empty($_SESSION['old']['lang']) ? 'selected' : '' ?> hidden>
              Select Language
            </option>
            <option value="ar" <?= (($_SESSION['old']['lang'] ?? '') === 'ar') ? 'selected' : '' ?>>
              Arabic
            </option>
            <option value="en" <?= (($_SESSION['old']['lang'] ?? '') === 'en') ? 'selected' : '' ?>>
              English
            </option>
          </select>
          <span class="text-danger ms-2 fs-4">*</span>
        </div>
        <?php
        if (isset($_SESSION['errors']['lang'])) {
          echo '<div class="alert mt-2 alert-danger" role="alert">'
            . $_SESSION['errors']['lang']
            . '</div>';
        }
        ?>

      </div>

      <div class="row mb-3 align-items-center">
        <label for="file" class="col-sm-3 col-form-label">Photo</label>

        <div class="col-sm-9 d-flex align-items-center">
          <input type="file" class="form-control" id="file" name="image" />
          <span class="text-danger ms-2 fs-4">*</span>

        </div>
        <?php
        if (isset($_SESSION['errors']['image'])) {
          echo '<div class="alert  mt-2 alert-danger" role="alert">'
            . $_SESSION['errors']['image']
            . '</div>';
        }
        ?>
      </div>
      <button type="submit" class="btn mt-1 btn-info  w-100">Send</button>
    </form>
  </div>
</body>

</html>