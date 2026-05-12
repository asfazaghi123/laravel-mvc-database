<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
</head>
<body>

    <h1>Tambah Mahasiswa</h1>

    <form action="/tambah" method="POST">

        @csrf

        <input type="text" name="nama" placeholder="Nama">
        <br><br>

        <input type="text" name="nim" placeholder="NIM">
        <br><br>

        <button type="submit">
            Simpan
        </button>

    </form>

</body>
</html>