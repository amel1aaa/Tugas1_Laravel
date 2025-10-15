<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penulis Ku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaf7ea;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #1e7b1e;
            padding: 20px 0;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th {
            background-color: #2e8b57;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f7fff7;
        }
        tr:hover {
            background-color: #d6f5d6;
        }
        img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #c6e6c6;
        }
        footer {
            text-align: center;
            color: #666;
            font-size: 14px;
            padding: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h1>✨ Daftar Penulis Indonesia✨ </h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nama Penulis</th>
                <th>Biografi Singkat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($author as $a)
            <tr>
                <td>{{ $a['id'] }}</td>
                <td>
                    <img src="
                        @switch($a['id'])
                            @case(1) https://i.pinimg.com/736x/b5/94/39/b594390b04699071cc7382db1023e6aa.jpg @break
                            @case(2) https://i.pinimg.com/1200x/c3/05/9d/c3059d87f13ae9ede10c21f33987b453.jpg @break
                            @case(3) https://i.pinimg.com/736x/a2/65/03/a2650310931ef4b225462c495014a30e.jpg @break
                            @case(4) https://cdn1-production-images-kly.akamaized.net/goNtHZidPFOZYnwgoXTZuw-MEFk=/1200x1200/smart/filters:quality(75):strip_icc():format(webp)/kly-media-production/medias/1702088/original/085650600_1504695394-ahmad_fuadi.jpeg @break
                            @case(5) https://tse1.mm.bing.net/th/id/OIP.6WbJ7eETysMNekvI9DOkJgAAAA?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3 @break
                        @endswitch
                    " alt="{{ $a['name'] }}">
                </td>
                <td><strong>{{ $a['name'] }}</strong></td>
                <td>{{ $a['bio'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        © {{ date('Y') }} Amelia Ardhana Riswadi - Politeknik Negeri Sriwijaya ✨
    </footer>
</body>
</html>