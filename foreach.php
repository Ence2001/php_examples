<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $aylar=array("Ocak","Subat","Mart","Nisan","Mayis","Haziran","Temmuz",
"Agustos","Eylül","Ekim","Kasim","Aralik");

    foreach($aylar as $deger){
        echo $deger,"<br>";
    }
    ?>
</body>
</html>