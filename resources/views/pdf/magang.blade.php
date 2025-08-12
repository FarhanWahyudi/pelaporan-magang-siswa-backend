
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">SISWA</th>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">KELAS</th>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">DUDI</th>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">PERIODE</th>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">STATUS</th>
                <th style="text-align: left; border: 1px solid #000; padding: 10px;">NILAI</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($dataMagang as $magang)
                <tr>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->user->siswa->nama}}</td>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->user->siswa->kelas . ' ' . $magang->user->siswa->jurusan}}</td>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->dudi->nama_perusahaan}}</td>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->periode_mulai . ' s.d ' . $magang->periode_selesai}}</td>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->status}}</td>
                    <td style="border: 1px solid #000; padding: 10px;">{{$magang->nilai}}</td>
                </tr>
            @endforeach

        </tbody>
    </table>
</body>
</html>
