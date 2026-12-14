<?php
// Kết nối cơ sở dữ liệu SQLite qua PDO
$db = new PDO('sqlite:' . __DIR__ . '/bookstore.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Tạo bảng books và thêm dữ liệu mẫu nếu chưa có
$db->exec("CREATE TABLE IF NOT EXISTS books (
    id TEXT PRIMARY KEY,
    title TEXT NOT NULL,
    author TEXT NOT NULL,
    price TEXT NOT NULL
)");

$count = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
if ($count == 0) {
    $stmt = $db->prepare("INSERT INTO books (id, title, author, price) VALUES (?, ?, ?, ?)");
    $sampleData = [
        ["S01", "Phát triển phần mềm nguồn mở", "Nguyễn Văn A", "120.000 đ"],
        ["S02", "Lập trình Web với PHP & Database", "Trần Thị B", "150.000 đ"],
        ["S03", "Thực hành Docker & Microservices", "Lê Văn C", "185.000 đ"],
        ["S04", "Quản trị mã nguồn với Git & CI/CD", "Phạm Minh D", "135.000 đ"],
        ["S05", "Xây dựng ứng dụng ASP.NET Core MVC", "Hoàng Gia E", "195.000 đ"]
    ];
    foreach ($sampleData as $row) {
        $stmt->execute($row);
    }
}

// Truy vấn dữ liệu từ database (có hỗ trợ tìm kiếm)
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($keyword !== '') {
    $stmt = $db->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ?");
    $stmt->execute(["%$keyword%", "%$keyword%"]);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $books = $db->query("SELECT * FROM books")->fetchAll(PDO::FETCH_ASSOC);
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
        .badge { display: inline-block; background: #27ae60; padding: 4px 10px; border-radius: 4px; font-size: 13px; margin-top: 8px; }
        .search-box { margin: 20px 0; display: flex; gap: 10px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #34495e; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hệ Thống Quản Lý Nhà Sách (Bookstore)</h2>
        <p>Sinh viên: <strong>Nguyễn Thị Thúy Vy</strong> | MSSV: <strong>DH52302352</strong></p>
        <span class="badge">Trạng thái Database: Kết nối PDO SQLite thành công</span>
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
                    <td><?= htmlspecialchars($book['id']) ?></td>
                    <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
