<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav>
        <div class="navbar bg-neutral text-neutral-content">
            <div class="flex-1">
                <a href="<?= BASE_URL; ?>/home" class="btn btn-ghost text-xl">Pendaftaran Beasiswa</a>
            </div>
            <div class="flex-none">
                <ul class="menu menu-horizontal px-1">
                <li><a href="<?= BASE_URL; ?>/home">Pilihan Beasiswa</a></li>
                <li><a href="<?= BASE_URL; ?>/daftar">Daftar</a></li>
                <li><a href="<?= BASE_URL; ?>/hasil">Hasil</a></li>
                </ul>
            </div>
        </div>
    </nav>

    

    


