<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <h1>change password</h1>
    <div><?php echo validation_errors() ?></div>
    <?php  if(isset($message)){
        echo $message;
        }
    ?>
    <div class="container">
        <form method="post" action="<?= base_url('user/update_password') ?>">

            <div class="row">
                <div class="col-25">
                    <label for="old_password">Old Password</label>
                </div>
                <div class="col-75">
                    <input type="password" id="old_password" name="old_password" placeholder="Old password">
                </div>
            </div>

            <div class="row">
                <div class="col-25">
                    <label for="new_password">New Password</label>
                </div>
                <div class="col-75">
                    <input type="password" id="new_password" name="new_password" placeholder="New password">
                </div>
            </div>

            <div class="row">
                <div class="col-25">
                    <label for="confirm_password">Confirm Password</label>
                </div>
                <div class="col-75">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password">
                </div>
            </div>
            <div class="row">
                <input type="submit" value="submit">
            </div>

        </form>
    </div>
</body>
</html>