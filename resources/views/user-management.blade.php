<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
        }

        h1 {
            margin-top: 40px;
            color: #2c3e50;
        }

        p {
            color: #555;
        }

        .table-box {
            display: inline-block;
            margin-top: 20px;
        }

        table {
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 10px rgba(238, 8, 154, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #c6f01b;
            color: white;
            padding: 12px 20px;
        }

        td {
            padding: 10px 20px;
            border-bottom: 1px solid #f60c0ce6;
        }

        tr:nth-child(even) {
            background-color: #0a82eb;
        }

        tr:hover {
            background-color: #1b81ed;
            transition: 0.3s;
        }
    </style>
</head>
<body>

    <h1>User Management</h1>
    <p>Ini adalah halaman user management</p>

    <div class="table-box">
        <table>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Jurusan</th>
                <th>Prodi</th>
            </tr>

            @foreach($users as $user)
            <tr>
                <td>{{ $user['nama'] }}</td>
                <td>{{ $user['npm'] }}</td>
                <td>{{ $user['jurusan'] }}</td>
                <td>{{ $user['prodi'] }}</td>
            </tr>
            @endforeach
        </table>
    </div>

</body>
</html>