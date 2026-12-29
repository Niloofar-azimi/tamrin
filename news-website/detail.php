
<?php
$connection = mysqli_connect("localhost", "root", "", "news");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8mb4");

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = "SELECT * FROM irannews WHERE id = $id";
$result = mysqli_query($connection, $query);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $row ? htmlspecialchars($row['title']) : "خبر پیدا نشد"; ?>
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            direction: rtl;
            text-align: right;
            font-family: Tahoma, Arial, sans-serif;
            line-height: 2;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
        }

        h1 {
            color: #292929;
            font-size: 28px;
            border-bottom: 3px solid #b58b55;
            padding-bottom: 15px;
        }

        h2 {
            color: #8a633c;
            margin-top: 30px;
        }

        p {
            font-size: 16px;
            text-align: justify;
        }

        .news-image {
            display: block;
            max-width: 100%;
            width: 500px;
            height: auto;
            margin: 25px 0 25px auto;
            border-radius: 8px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #8a633c;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

<?php

if ($row) {

    echo "<h1>" . htmlspecialchars($row['title']) . "</h1>";

    // نمایش عکس خبر در صورت وجود
    if (!empty($row['newsPhoto'])) {

        $photoPath = __DIR__ . "/" . $row['newsPhoto'];

        if (is_file($photoPath)) {
            echo "<img class='news-image' src='" .
                htmlspecialchars($row['newsPhoto']) .
                "' alt='تصویر خبر'>";
        }
    }

    // نمایش متن کامل خبر
    $newsFull = trim($row['newsFull']);

    if (
        str_ends_with($newsFull, '.htm') ||
        str_ends_with($newsFull, '.html')
    ) {

        $filePath = __DIR__ . "/" . $newsFull;

        if (is_file($filePath)) {
            include $filePath;
        } else {
            echo "<p>فایل متن کامل خبر پیدا نشد.</p>";
        }

    } else {

        echo "<p>" .
            nl2br(htmlspecialchars($newsFull)) .
            "</p>";

    }

} else {

    echo "<h2>خبر پیدا نشد.</h2>";

}

?>

<a class="back-link" href="index.php">بازگشت به صفحه اخبار</a>

</div>

</body>
</html>

<?php
mysqli_close($connection);
?>
