<?php
// --- KONFIGURASI DATABASE ---
// 'db' adalah nama service database yang kita tulis di docker-compose.yml
// Docker otomatis mengubah nama 'db' menjadi IP address container database.
$host = 'db'; 

// Menggunakan User Biasa (Sesuai best practice keamanan)
$user = 'user_pso';
$pass = 'password_rahasia';
$db   = 'kampus_db';

// --- KONEKSI KE DATABASE ---
$conn = new mysqli($host, $user, $pass, $db);

// Cek jika koneksi gagal
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// --- AMBIL DATA MAHASISWA ---
$sql = "SELECT * FROM mahasiswa";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas PSO Kelompok 5</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .container {
            background-color: white;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 { color: #333; }
        .status {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid green;
            border-radius: 5px;
            background-color: #e8f5e9;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Data Mahasiswa</h1>
        
        <div class="status">
            ✅ Berhasil Terhubung ke Database
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    // Loop data dari database
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Belum ada data mahasiswa. Silakan input via terminal.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
<?php
// Tutup koneksi
$conn->close();
?>