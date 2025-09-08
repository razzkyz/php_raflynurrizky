<?php

$koneksi = mysqli_connect("localhost", "root", "", "asec");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


$filter = "";
if (!empty($_GET['hobi'])) {
    $cari = mysqli_real_escape_string($koneksi, $_GET['hobi']);
    $filter = "WHERE h.hobi LIKE '%$cari%'";
}


$sql = "
    SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
    FROM hobi h
    JOIN person p ON h.person_id = p.id
    $filter
    GROUP BY h.hobi
    ORDER BY jumlah_person DESC
";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hobi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        .container {
            width: 500px;
            margin: auto;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,.1);
        }
        h2 { text-align: center; }
        form { margin-bottom: 15px; text-align: center; }
        input[type="text"] {
            padding: 6px;
            width: 200px;
        }
        input[type="submit"] {
            padding: 6px 12px;
            background: #28a745;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover { background: #1e7a34; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Hobi</h2>
    <form method="get">
        <input type="text" name="hobi" placeholder="Cari hobi..." value="<?php echo isset($_GET['hobi']) ? $_GET['hobi'] : ''; ?>">
        <input type="submit" value="Search">
    </form>
    <table>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['hobi']}</td>
                        <td>{$row['jumlah_person']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Data tidak ditemukan</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
