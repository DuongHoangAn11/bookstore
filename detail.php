<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute(array($id));

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Khong tim thay sach!");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sách</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>BOOKSTORE</h1>
    <nav><a href="index.php">Trang chủ</a></nav>
</header>

<div class="container">
    <h2>Chi tiết sách</h2>

    <div class="book-detail">

        <?php if (!empty($book["image"])) { ?>
            <img src="assets/images/<?php echo htmlspecialchars($book["image"]); ?>">
        <?php } ?>

        <div>
            <h2><?php echo htmlspecialchars($book["name"]); ?></h2>

            <p>Tác giả:
                <?php echo htmlspecialchars($book["author"]); ?>
            </p>

            <h3 class="price">
                <?php echo number_format($book["price"]); ?> đ
            </h3>

            <p><?php echo nl2br(htmlspecialchars($book["description"])); ?></p>

            <a class="detail" href="index.php">Quay lại</a>
        </div>

    </div>
</div>

</body>
</html>
