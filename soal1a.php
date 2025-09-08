<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 1</title>
    <style>
        body{
            margin:0;
            padding:0;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            font-family: Arial, sans-serif;
            background:#f0f0f0;
        }
        .box{
            background:#fff;
            border:1px solid #444;
            padding:20px;
            border-radius:8px;
            text-align:center;
            box-shadow:0 3px 8px rgba(0,0,0,.2);
        }
        input[type="number"], input[type="text"]{
            padding:5px;
            margin:4px;
            border:1px solid #aaa;
            border-radius:4px;
        }
        input[type="submit"]{
            margin-top:10px;
            padding:7px 20px;
            background:#28a745;
            border:none;
            color:#fff;
            border-radius:5px;
            cursor:pointer;
        }
        input[type="submit"]:hover{
            background:#1f7a34;
        }
    </style>
</head>
<body>
<div class="box">
<?php

if(!isset($_POST['step'])){
    ?>
    <form method="post">
        <label>Inputkan Jumlah Baris:</label><br>
        <input type="number" name="baris" required> <small>Contoh:1</small><br><br>

        <label>Inputkan Jumlah Kolom:</label><br>
        <input type="number" name="kolom" required> <small>Contoh:3</small><br><br>

        <input type="hidden" name="step" value="2">
        <input type="submit" value="SUBMIT">
    </form>
    <?php
}
elseif($_POST['step']==2){
    $b = $_POST['baris'];
    $k = $_POST['kolom'];
    ?>
    <form method="post">
        <?php
        for($i=1;$i<=$b;$i++){
            for($j=1;$j<=$k;$j++){
                echo $i.".".$j.": <input type='text' name='data[$i][$j]' required> ";
            }
            echo "<br><br>";
        }
        ?>
        <input type="hidden" name="baris" value="<?php echo $b; ?>">
        <input type="hidden" name="kolom" value="<?php echo $k; ?>">
        <input type="hidden" name="step" value="3">
        <input type="submit" value="SUBMIT">
    </form>
    <?php
}
elseif($_POST['step']==3){
    $b = $_POST['baris'];
    $k = $_POST['kolom'];
    $isi = $_POST['data'];

    echo "<h3>Hasil Input:</h3>";
    echo "<div style='text-align:left;'>";
    for($i=1;$i<=$b;$i++){
        for($j=1;$j<=$k;$j++){
            echo $i.".".$j." : <b>".htmlspecialchars($isi[$i][$j])."</b><br>";
        }
    }
    echo "</div>";
}
?>
</div>
</body>
</html>
