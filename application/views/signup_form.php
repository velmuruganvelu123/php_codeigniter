<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body class="bg-light vh-100">
    <div class="container vh-100">
        <div class="row align-items-center vh-100">
            <div class="col-lg-5 mx-auto">
                <div class="bg-white p-5 rounded shadow">
                    <form method="POST" action="<?= base_url('user/submit') ?>">
                        <div class="text-center">
                            <h4>Signup</h4>
                        </div>

                        <div><?php echo validation_errors()?></div>
                        <div class="mb-3">
                            <label for="name" class="form-label">name </label>
                            <input type="text" class="form-control"  name="name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">email </label>
                            <input type="email" class="form-control"  name="email">
                        </div>
                        <div class="mb-3">
                            <label for="Password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button><br><br>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>