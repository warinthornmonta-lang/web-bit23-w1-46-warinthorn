<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
    body{
        font-family: Comic Sans MS, Arial, sans-serif;
        background-color: #ffeef8;
        text-align: center;
        margin-top: 30px;
    }

    h1{
        background-color: #ffb6c1;
        color: white !important;
        display: inline-block;
        padding: 15px 25px;
        border-radius: 20px;
        border: 3px solid #ff69b4;
    }

    a{
        display: inline-block;
        margin: 15px;
        padding: 10px 20px;
        background-color: #87cefa;
        color: white;
        text-decoration: none;
        border-radius: 15px;
        border: 2px solid #4da6ff;
    }

    form{
        background-color: white;
        width: 300px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 20px;
        border: 3px solid #ffb6c1;
    }

    label{
        font-size: 18px;
        color: #ff69b4;
        font-weight: bold;
    }

    input[type="number"]{
        width: 80%;
        padding: 8px;
        margin: 10px 0;
        border: 2px solid #ffb6c1;
        border-radius: 10px;
    }

    input[type="submit"]{
        background-color: #ff69b4;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
    }

    input[type="submit"]:hover{
        background-color: #ff1493;
    }

    h2{
        color: #ff69b4;
    }
</style>

</head>
<body>
    
    <?php
        echo "<h1 style='color:red'>w1 - Warinthorn monta BIT.2/3 No.46</h1>";
    ?>

   <a href="index.php">index Loop</a>

    <form action="">
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวณ">

    </form>

    <?php
        if( isset( $_GET["num"])) 
        {
            $num = $_GET["num"];

            echo"<h2>สูตรคูณแม่" . $num . "</h2>";

            $i = 1;
            while ($i <= 12) {
                // echo $i . "<br>";
                echo $num . " x " . $i . " = " . $num * $i . "<br>";
                $i++;
            }
        }
    ?>



</body>
</html>