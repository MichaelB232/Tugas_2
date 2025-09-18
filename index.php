<?php
$fruits = [
    [
        "name" => "Mangga",
        "info" => "Manis, kadang kecut"
    ],
    [
        "name" => "Jeruk",
        "info" => "Kecut"
    ],
    [
        "name" => "Alpukat",
        "info" => "Biasa aja"
    ]
]
?>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<style>
    .content-gw{
        display: flex;
    }
    .content-gw .card{
        margin: 10px;
    }
</style>
<body>
    <h2>Daftar Buah-Buahan</h2>
    <hr>
    <div class="content-gw">

        <?php foreach ($fruits as $fruit): ?>
            <div class="card" style="width: 18rem;">
                <?php if ($fruit["name"] == "Jeruk"): ?>
                    <div class="card-body" style="background-color: orange; border-radius:5px">
                    <?php else : ?>
                        <div class="card-body">
                        <?php endif; ?>
                        <h5 class="card-title"><?php echo $fruit["name"] ?></h5>
                        <p class="card-text"><?php echo $fruit["info"] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>