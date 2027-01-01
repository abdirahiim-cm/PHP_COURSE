<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="week5.php" method= "post" enctype= "multipart/form-data">
        <label for="">Select image</label> "<hr>"
        <input type="file" name="stdimage"> "<hr>"
        <input type="submit" name="submit" value="Upload image">

    </form>

    <?php
// read all
if (!empty ($_FILES['Stdimage']["name"]))  // true or false
    {
        echo "File Name is:" .$_FILES ['stdimage '] ['name']; 
        echo "<hr>";
        echo "File Size type:" .$_FILES ['stdimage '] ['size'];
        echo "<hr>";
        echo "File Temp size:" .$_FILES ['stdimage '] ['temp_name'];
        echo "<hr>";
        echo "File type:" .$_FILES ["stdimage"] ["type"];
       
    }
    else
        {
            echo "no file selected";
        }

        // move the upload file
        $temp = $_FILES ['Stdimg'] ['temp_name'];
        $destination = "d:/PHP/New PHP_Update/test/". $_FILES ['stdimage'] ['name'];

        if(move_uploaded_file ($temp, $destination)) {
            echo "File uploaded successfully";
        } else 
        {
            echo "File upload failed";
        }
        ?>

</body>
</html>