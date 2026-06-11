<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body{
            background:#fff0f5;
            font-family: Arial, sans-serif;
            text-align:center;
        }

        h1{
            color:#ff69b4;
        }

        a{
            color:#ff69b4;
            text-decoration:none;
            font-weight:bold;
        }

        a:hover{
            color:#ff1493;
        }

        form{
            margin-top:20px;
        }

        label{
            color:#d63384;
            font-weight:bold;
        }

        input[type="number"]{
            padding:8px;
            border:2px solid #ffb6c1;
            border-radius:5px;
            margin-top:10px;
        }

        input[type="submit"]{
            background:#ff69b4;
            color:white;
            border:none;
            padding:8px 16px;
            border-radius:5px;
            cursor:pointer;
        }

        input[type="submit"]:hover{
            background:#ff1493;
        }

        h2{
            color:#d63384;
            margin-top:20px;
        }

        .result{
            color:#c2185b;
            line-height:1.8;
            margin-top:10px;
        }
    </style>

</head>
<body>

    <?php
        echo "<h1 style='color:pink'>W1 - Saowanee Thaiwat BIT.2/3 No.20</h1>";
    ?>

    <a style='color:pink'href="index.php">for Loop</a>

    <form action="">
        <label For="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if( isset( $_GET["num"] )){

           $num = $_GET["num"];

           echo "<h2> สูตรคูณแม่ ". $num ."</h2>";

           $i = 1;
           while($i <= 12){
                echo $num . " x " . $i . " = " . $num * $i . "<br>" ;
                $i++;
           }
        }
    ?>
</body>
</html>
