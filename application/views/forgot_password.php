<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1>Forgot password</h1>
<div><?php echo validation_errors() ?></div>
<div class="container">
    <form method="post" action="base_url('user/send_password')">
        <div class="row">
            <label for="old_password">please enter your account email</label> 
        </div>
        <div class="row">
            <div class="col">
                <input type="password" id="email" name="email" placeholder="your email">
            </div>          
        </div>
        <div class="row">
            <div class="col">
                <input type="submit" value="send email">
            </div>
        </div>
    </form>
</div>
</body>
</html>