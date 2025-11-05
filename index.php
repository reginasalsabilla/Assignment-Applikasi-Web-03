<?php
include 'rumus.php';
$hasil = "";
$volume = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pilihan = $_POST['pilihan'];
    if ($pilihan == "datar") {
        $panjang = $_POST['panjang'];
        $lebar = $_POST['lebar'];
        $volume = luasPersegiPanjang($panjang, $lebar);
        $hasil = "Luas Persegi Panjang = " . $volume . " satuan²";
    } elseif ($pilihan == "ruang") {
        $panjang = $_POST['panjang'];
        $lebar = $_POST['lebar'];
        $tinggi = $_POST['tinggi'];
        $volume = volumeBalok($panjang, $lebar, $tinggi);
        $hasil = "Volume Balok = " . $volume . " satuan³";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Geometri Modern</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #667eea;
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        select, input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        select:hover, input:hover {
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(-1px);
        }

        .hasil-container {
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 16px;
            text-align: center;
            animation: bounceIn 0.6s ease-out;
            display: <?php echo $hasil ? 'block' : 'none'; ?>;
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                transform: scale(1);
            }
        }

        .hasil-container h3 {
            color: white;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .hasil-value {
            color: white;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .icon {
            font-size: 48px;
            margin-bottom: 10px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        #tinggiInput {
            transition: all 0.4s ease;
            overflow: hidden;
        }

        .shape-preview {
            text-align: center;
            margin: 20px 0;
            font-size: 60px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shape-icon {
            animation: rotate3d 4s ease-in-out infinite;
        }

        @keyframes rotate3d {
            0%, 100% {
                transform: perspective(400px) rotateY(0deg);
            }
            50% {
                transform: perspective(400px) rotateY(180deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Geometri</h2>
        <p class="subtitle">Hitung luas dan volume dengan mudah</p>
        
        <form method="post" action="">
            <div class="form-group">
                <label>🎯 Pilih Jenis Bangun:</label>
                <select name="pilihan" required onchange="toggleInput(this.value)">
                    <option value="">-- Pilih Bangun --</option>
                    <option value="datar" <?php echo (isset($_POST['pilihan']) && $_POST['pilihan'] == 'datar') ? 'selected' : ''; ?>>📏 Persegi Panjang (2D)</option>
                    <option value="ruang" <?php echo (isset($_POST['pilihan']) && $_POST['pilihan'] == 'ruang') ? 'selected' : ''; ?>>📦 Balok (3D)</option>
                </select>
            </div>

            <div class="shape-preview" id="shapePreview"></div>

            <div class="form-group">
                <label>📏 Panjang:</label>
                <input type="number" name="panjang" step="any" required value="<?php echo isset($_POST['panjang']) ? $_POST['panjang'] : ''; ?>">
            </div>

            <div class="form-group">
                <label>📐 Lebar:</label>
                <input type="number" name="lebar" step="any" required value="<?php echo isset($_POST['lebar']) ? $_POST['lebar'] : ''; ?>">
            </div>

            <div id="tinggiInput" style="display:<?php echo (isset($_POST['pilihan']) && $_POST['pilihan'] == 'ruang') ? 'block' : 'none'; ?>;">
                <div class="form-group">
                    <label>📊 Tinggi:</label>
                    <input type="number" name="tinggi" step="any" value="<?php echo isset($_POST['tinggi']) ? $_POST['tinggi'] : ''; ?>">
                </div>
            </div>

            <button type="submit">✨ Hitung Sekarang</button>
        </form>

        <?php if ($hasil): ?>
        <div class="hasil-container">
            <h3>Hasil Perhitungan:</h3>
            <div class="hasil-value"><?php echo $volume; ?></div>
            <p style="color: white; margin-top: 10px;"><?php echo $hasil; ?></p>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleInput(value) {
            const tinggiInput = document.getElementById('tinggiInput');
            const shapePreview = document.getElementById('shapePreview');
            
            if (value === 'ruang') {
                tinggiInput.style.display = 'block';
                tinggiInput.style.maxHeight = '200px';
                shapePreview.innerHTML = '<span class="shape-icon">📦</span>';
            } else if (value === 'datar') {
                tinggiInput.style.display = 'none';
                tinggiInput.style.maxHeight = '0';
                shapePreview.innerHTML = '<span class="shape-icon">▭</span>';
            } else {
                tinggiInput.style.display = 'none';
                shapePreview.innerHTML = '';
            }
        }

        // Jalankan saat halaman dimuat untuk mempertahankan state
        window.onload = function() {
            const pilihan = document.querySelector('select[name="pilihan"]').value;
            if (pilihan) {
                toggleInput(pilihan);
            }
        };

        // Tambahkan animasi pada input saat diketik
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                this.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
            });
        });
    </script>
</body>
</html>