<?php
require_once "db.php";

$keyword = isset($_GET["search"]) ? trim($_GET["search"]) : "";

$sql = "SELECT * FROM books WHERE name LIKE ? ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(array("%" . $keyword . "%"));

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - Cửa hàng sách</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>BOOKSTORE</h1>
    <div>Code 2proJ ==> Dãy 2</div>
    <nav>
        <a href="index.php">Trang chủ</a>
        <a href="admin/login.php">Quản trị</a>
    </nav>
</header>

<div class="container">

    <h2>Danh sách sách</h2>

    <form method="GET" class="search">
        <input type="text" name="search"
               placeholder="Nhập tên sách..."
               value="<?php echo htmlspecialchars($keyword); ?>">

        <button type="submit">Tìm kiếm</button>
    </form>

    <div class="books">

        <?php foreach ($books as $book) { ?>

            <div class="book">

                <div class="book-image">
                    <?php if (!empty($book["image"])) { ?>
                        <img src="assets/images/<?php echo htmlspecialchars($book["image"]); ?>">
                    <?php } else { ?>
                        <div class="no-image">Không có ảnh</div>
                    <?php } ?>
                </div>

                <h3>
                    <?php echo htmlspecialchars($book["name"]); ?>
                </h3>

                <p>Tác giả:
                    <?php echo htmlspecialchars($book["author"]); ?>
                </p>

                <p class="price">
                    <?php echo number_format($book["price"]); ?> đ
                </p>

                <a class="detail"
                   href="detail.php?id=<?php echo $book["id"]; ?>">
                    Xem chi tiết
                </a>

            </div>

        <?php } ?>

        <?php if (count($books) == 0) { ?>
            <p>Không tìm thấy sách!</p>
        <?php } ?>

    </div>
</div>

<footer>
    <p>© 2026 BOOKSTORE - Cửa hàng sách trực tuyến</p>
</footer>

</body>
</html>
