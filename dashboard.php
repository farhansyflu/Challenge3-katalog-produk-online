<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: loginAdmin.php");
    exit;
}

require "function.php";

$datas = query("SELECT * FROM katalogproduk");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>

<style>
*, body{
margin: 0;
padding: 0;
box-sizing: border-box;
font-family: "Inter", sans-serif;
font-optical-sizing: auto;
font-style: normal;
}

.wrapper{
    max-height: 200vh;
    padding: 50px;
}

.container{
    background-color:white; 
    width:100%; 
    max-height:100%;
    padding:25px; 
    border-radius:25px; 
    border:1px solid rgba(0, 0, 0, 0.3); 
    box-shadow: 2px 4px 8px rgba(0,0,0,0.3);
}

.label-container{
    display: flex; 
    gap:50px; 
    padding:0px 15px; 
    border-radius:10px; 
    margin-bottom: 10px;
}

.card-container{
    overflow-y:auto; 
    display:flex; 
    flex-direction: column; 
    gap:10px; 
    height:95%;
}

.card{
    display: flex; 
    gap:50px; 
    background-color: white; 
    border: 1px solid rgba(0, 0, 0, 0.3); 
    padding:15px; 
    border-radius:15px; 
    height:80px; 
    align-items:center;
}

.btnTambah{
    padding:15px 30px; 
    border-radius:10px; 
    border:none; 
    background-color: #222222ff;
    color: white;
}

.btnTambah:hover{
    background-color:black; 
    cursor: pointer;
}

p{
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

a{
text-decoration: none;
}

.btnEdit{
color:rgb(88, 88, 255);
}

.btnEdit:hover{
    color:blue;
}

.btnHapus{
color:rgb(255, 88, 88);
}

.btnHapus:hover{
    color:red;
}
</style>

<body>
    <div class="wrapper">
        <div style="height:90%;">
            <h1 style="margin-bottom: 25px;">Dashboard</h1>

            <div style="margin-bottom:10px; display:flex; justify-content: end; align-items: center;">
                <a href="add.php" class="btnTambah">+ Tambah</a>
            </div>
            <div class="container">
                <div class="label-container">
                    <div style="width:150px;">
                        <h3>Produk</h3>
                    </div>
                    <div style="width:600px;">
                        <h3>Deskripsi</h3>
                    </div>
                    <div style="width: 150px;">
                        <h3>Harga</h3>
                    </div>
                    <div>
                        <h3>Gambar</h3>
                    </div>
                </div>
                <div class="card-container">
                  <?php foreach($datas as $data) : ?>
                      <div class="card">
                        <div style="width:150px;">
                            <p><?= $data["nama"] ?></p>
                        </div>
                        <div style="width:600px;">
                            <p><?= $data["deskripsi"] ?></p>
                        </div>
                        <div style="width: 150px;">
                            <p>Rp.<?= number_format($data["harga"], 0, ',', '.') ?></p>
                        </div>
                        <div>
                            <img src="/assets/productImg/<?= $data["gambar"] ?>" style="width:50px; height:50px; border-radius: 6px; margin-right:25px;" ></img>
                        </div>
                        <div>
                            <a href="edit.php?id=<?= $data["id"] ?>" class="btnEdit">Edit</a>
                        </div>
                        <div>
                            <a href="hapus.php?id=<?= $data["id"] ?>" class="btnHapus"  name="hapus" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Hapus</a>
                        </div>
                    </div>
                  <?php endforeach ?>
                    
                 </div>
            </div>
        </div>
     </div>
        
    </div>
</body>
</html>