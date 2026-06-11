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
            margin-top:20px;
        }

        a{
            display:inline-block;
            margin-top:10px;
            color:#ff69b4;
            text-decoration:none;
            font-weight:bold;
            padding:6px 12px;
            border:1px solid #ffb6c1;
            border-radius:6px;
            background:#fff;
        }

        a:hover{
            background:#ff69b4;
            color:#fff;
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
            border-radius:6px;
            margin-top:10px;
        }

        input[type="submit"]{
            background:#ff69b4;
            color:white;
            border:none;
            padding:8px 16px;
            border-radius:6px;
            cursor:pointer;
            margin-top:10px;
        }

        input[type="submit"]:hover{
            background:#ff1493;
        }

        h2{
            color:#d63384;
            margin-top:20px;
        }

        div, br{
            color:#c2185b;
        }
    </style>

</head>
<body>

    <?php
        echo "<h1 style='color:pink'>W1 - Saowanee Thaiwat BIT.2/3 No.20</h1>";
    ?>

    <a href = "while.php"> While Loop </a>

    <form action="">
        <label For="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if( isset( $_GET["num"] )){

           $num = $_GET["num"];

           echo "<h2> สูตรคูณแม่ ". $num ."</h2>";

           //. เริ่มต้น      สิ้นสุด    เพิ่มทีละ
           for($i = 1; $i <= 12; $i++ ){
                echo $num . " x " . $i .  " = "  . $num * $i .  " <br> " ;
           }
        }
    ?>
</body>
</html>