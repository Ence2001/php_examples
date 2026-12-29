<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<table border=1><tr>";
    for($i=1;$i<=5;$i++)
        {
           echo "<td>";
                    for($a=1;$a<=10;$a++)
                        {
                            echo "$i*$a= ".$i*$a;
                            echo "<br>";
                        }   
              echo "</td>";  
        }
        echo "</tr></table>";
    ?>
</body>
</html>