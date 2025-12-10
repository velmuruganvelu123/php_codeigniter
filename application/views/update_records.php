<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update data</title>
</head>
<body>
    <?php
    $i=1;
    foreach ($data as $row)
    {
        ?>
        <form method='post'> 
            <table width="600" border="1" cellspacing="5" cellpadding="5">
            <tr>
                <td width="230">First name</td>
                <td width="329"><input type="text" name="first_name" value="<?php echo $row->first_name; ?>"/></td>
            </tr>
            <tr>      
                <td>Last name</td>
                <td><input type="text" name="last_name" value="<?php echo $row->last_name; ?>"></td>
            </tr>
            <tr>
                <td>Email id</td>
                <td><input type="text" name="email" value="<?php echo $row->email; ?>"></td>
            </tr>
            <tr>
                <td colspan ="2" align="center">
                <input type="submit" name="update" value="update_record"/> </td>   
            </tr>
</table>
    </form>  
    <?php }
    ?>
    
</body>
</html>