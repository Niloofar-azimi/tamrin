<?php
$connection = mysqli_connect("localhost", "root", "", "news");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8mb4");

$query = "SELECT * FROM irannews";
$result = mysqli_query($connection, $query);

while ($row = mysqli_fetch_assoc($result)) {
  echo "<h2><a href='detail.php?id=" . $row['id'] . "'>" . $row['title'] . "</a></h2>";
    echo "<p>" . $row['newsShort'] . "</p>";
    echo "<hr>";
}

mysqli_close($connection);
?>