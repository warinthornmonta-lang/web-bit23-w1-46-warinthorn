                    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>



</head>
<body>
    
    <?php
        echo "<h1 style='color:red'>w1 - Warinthorn monta BIT.2/3 No.46</h1>";
    ?>

   <a href="while.php">While Loop</a>

    <form action="">
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวณ">

    </form>
   


    xcvsdfas
    <?php
        if( isset( $_GET["num"])) 
        {
            $num = $_GET["num"];

            echo"<h2>สูตรคูณแม่" . $num . "</h2>";

            for($i = 1; $i <= 12; $i++) {
                echo $num . " x " . $i . " = " . $num * $i . "<br>";
            }
        }
    ?>

<style>
    body{
        font-family: Comic Sans MS, Arial, sans-serif;
        background-color: #eef5ff;
        text-align: center;
        margin-top: 30px;
    }

    h1{
        background-color: #b39ddb;
        color: white !important;
        display: inline-block;
        padding: 15px 25px;
        border-radius: 20px;
        border: 3px solid #7e57c2;
    }

    a{
        display: inline-block;
        margin: 15px;
        padding: 10px 20px;
        background-color: #81d4fa;
        color: white;
        text-decoration: none;
        border-radius: 15px;
        border: 2px solid #4fc3f7;
    }

    form{
        background-color: white;
        width: 300px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 20px;
        border: 3px solid #b39ddb;
    }

    label{
        font-size: 18px;
        color: #7e57c2;
        font-weight: bold;
    }

    input[type="number"]{
        width: 80%;
        padding: 8px;
        margin: 10px 0;
        border: 2px solid #b39ddb;
        border-radius: 10px;
    }

    input[type="submit"]{
        background-color: #7e57c2;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
    }

    input[type="submit"]:hover{
        background-color: #673ab7;
    }

    h2{
        color: #7e57c2;
    }
</style>
</body>
</html>