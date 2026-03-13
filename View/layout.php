<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            background: #f5f5f7;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        h1 {
            margin: 0;
            font-size: 2.2rem;
        }

        h1 a {
            text-decoration: none;
            color: #222;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        a {
            text-decoration: none;
            color: #0d6efd;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            padding: 0.85rem 1.2rem;
            border-radius: 10px;
            background: #0d6efd;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn:hover {
            background: #0b5ed7;
            text-decoration: none;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #bb2d3b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 0.9rem;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            margin-top: 0.4rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .actions a {
            margin-right: 0.8rem;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 1.2rem;
            background: #fafafa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h1><a href="/foods">🍔 Food App</a></h1>
            <a class="btn" href="/foods/create">+ Ajouter un plat</a>
        </div>

        <?= $content ?? '' ?>
    </div>
</body>
</html>
