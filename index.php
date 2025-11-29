<?php
include 'db.php';

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
          crossorigin="anonymous">
    <style>
        body {
            background-color: #fff9fc;
            font-family: 'Poppins', sans-serif;
            padding: 40px;
            position: relative;
        }

        h1 {
            text-align: left;
            font-weight: 700;
            color: #440832ff;
            
        }

        .container-table {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(58, 44, 44, 0.1);
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #744894ff;
            color: #fff;
        }

        th{
            padding: 12px;
            text-align: center;
            vertical-align: top;
            border: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 12px;
            text-align: left;
            vertical-align: top;
            border: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }


        
        .btn-custom {
            background-color: #744894ff;
            color: #ffffffff;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-custom:hover {
            background-color: #701758ff;
        }

        .btn-custom a {
            color: white;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="container-table">
        <div class="header-flex">
        <h1>Katalog Buku</h1>
        <div class="text-end">
            <button class="btn-custom"><a href="login.php">Login Admin</a></button>
        </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                        <?php if (!empty($row['cover'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['cover']) ?>" 
                         alt="Cover Buku" 
                         width="80" 
                         style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <span style="color:#888;">Tidak ada cover</span>
                <?php endif; ?>
            </td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['author']) ?></td>
                        <td><?= htmlspecialchars($row['year']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        © <?= date("Y") ?> Perpustakaan Online — Semua Hak Dilindungi
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous"></script>
</body>
</html>
