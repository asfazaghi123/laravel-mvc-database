<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

    <h1>Data Mahasiswa</h1>

    <a href="/form">
        Tambah Mahasiswa
    </a>

    <br><br>

    @foreach($data as $mhs)

        <p>
            {{ $mhs->nama }} - {{ $mhs->nim }}

            <a href="/edit/{{ $mhs->id }}">
                Edit
            </a>

            <a href="/hapus/{{ $mhs->id }}">
                Hapus
            </a>
        </p>

    @endforeach

</body>
</html>