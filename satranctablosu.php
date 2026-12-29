<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" width="500" height="500" align="center">
    <?php
    $harfler=array("","A","B","C","D","E","F","G","H");

    for($i=0;$i<=8;$i++) 
        {
            echo "<tr>";
            for($k=0;$k<=8;$k++)
                {
                    if($i==0&&$k==0)
                        {
                            echo "<td>*</td>";
                        }
                        else if($i==0)
                        {
                            echo "<td>".$harfler[$k]."</td>";
                        }
                        else if($k==0)
                            {
                                $sayi=9-$i;
                                echo "<td>$sayi</td>";
                            }
                            else{
                                if(($i+$k)%2==0){
                                    $renk="red";
                                }else{
                                    $renk="cyan";
                                }
                                echo "<td bgcolor='$renk'></td>";
                            }
                }
                echo "</tr>";
        }
    ?>
    </table>
</body>
</html>