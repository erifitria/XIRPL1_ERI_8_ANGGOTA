<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Anggota</title>

    <!-- CSS sederhana -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #4CAF50;
            padding: 14px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            margin: 20px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background: #4CAF50;
            color: white;
        }

        a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            background: #4CAF50;
            padding: 6px 12px;
            color: white;
            border-radius: 4px;
        }

        .btn:hover {
            background: #45a049;
        }
    </style>

</head>
<body>

<div class="navbar">
    Manajemen Anggota
</div>

<div class="container">