<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Ystrategy Finanças
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="./style/index.css">

    <link rel="icon" href="./logos/ystrategylogolaranja.png" type="image/x-icon">
</head>


<body>
    <?php

    if (isset($_SESSION['user'])) {
        include('./menu.php');
    } else {
        include('./logar.php');
    }
    ?>
</body>

</html>