<?php
$books = [
    ["id" => "S01", "title" => "Phát triển phần mềm nguồn mở", "author" => "Nguyễn Văn A", "price" => "120.000 đ"],
    ["id" => "S02", "title" => "Lập trình Web với PHP & MySQL", "author" => "Trần Thị B", "price" => "150.000 đ"],
    ["id" => "S03", "title" => "Thực hành Docker & Microservices", "author" => "Lê Văn C", "price" => "185.000 đ"],
    ["id" => "S04", "title" => "Quản trị mã nguồn với Git & CI/CD", "author" => "Phạm Minh D", "price" => "135.000 đ"],
    ["id" => "S05", "title" => "Xây dựng ứng dụng ASP.NET Core MVC", "author" => "Hoàng Gia E", "price" => "195.000 đ"]
];

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($keyword !== '') {
    $books = array_filter($books, function($b) use ($keyword) {
        return stripos($b['title'], $keyword) !== false || stripos($b['author'], $keyword) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - Nguyễn Thị Thúy Vy</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f8f9fa; }
        .header { background: #2c3e50; color: #fff; padding: 20px; border-radius: 8px; }
        .search-box { margin: 20px 0; display: flex; gap: 10px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #34495e; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hệ Thống Quản Lý Nhà Sách (Bookstore)</h2>
        <p>Sinh viên thực hiện: <strong>Nguyễn Thị Thúy Vy</strong> | MSSV: <strong>DH52302352</strong></p>
    </div>

    <form class="search-box" method="GET">
        <input type="text" name="q" placeholder="Nhập tên sách hoặc tác giả..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Tìm kiếm</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Mã Sách</th>
                <th>Tên Sách</th>
                <th>Tác Giả</th>
                <th>Giá Bán</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($books)): ?>
                <tr><td colspan="4" style="text-align:center;">Không tìm thấy sách phù hợp.</td></tr>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= $book['id'] ?></td>
                    <td><strong><?= $book['title'] ?></strong></td>
                    <td><?= $book['author'] ?></td>
                    <td><?= $book['price'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
