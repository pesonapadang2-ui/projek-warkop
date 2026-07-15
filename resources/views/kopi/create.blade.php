<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru | Espresso Haven</title>
    <style>
        :root {
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --accent-color: #b7094c;
            --text-color: #f4f1de;
            --text-muted: #a0a0a0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 40px 20px;
        }
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
        }
        h2 {
            margin-bottom: 20px;
            color: var(--accent-color);
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 12px;
            background-color: #121212;
            border: 1px solid #333;
            border-radius: 6px;
            color: #fff;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .btn-submit {
            background-color: var(--accent-color);
            color: white;
            border: none;
        }
        .btn-back {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid #333;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Tambah Racikan Kopi</h2>
        
        <form action="/kopi/store" method="POST">
            <!-- Token Keamanan Wajib Laravel -->
            @csrf
            
            <div class="form-group">
                <label>Nama Menu Kopi</label>
                <input type="text" name="nama_menu" placeholder="Contoh: Iced Latte" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rupiah)</label>
                <input type="number" name="harga" placeholder="Contoh: 25000" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi Rasa</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan rasanya..." required></textarea>
            </div>
            
            <div class="btn-group">
                <a href="/kopi" class="btn btn-back">Batal</a>
                <button type="submit" class="btn btn-submit">Simpan Menu</button>
            </div>
        </form>
    </div>

</body>
</html>
