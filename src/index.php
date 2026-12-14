<?php
require_once __DIR__ . '/config.php';

function h($str)
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function format_vnd($amount)
{
    return number_format((int) $amount, 0, ',', '.') . ' đ';
}

function get_fallback_books()
{
    return array(
        array('id' => 1, 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Kỹ thuật phần mềm', 'price' => 320000, 'stock' => 15),
        array('id' => 2, 'title' => 'Lập trình PHP & MySQL thực chiến', 'author' => 'Nguyễn Văn An', 'category' => 'Web Development', 'price' => 185000, 'stock' => 24),
        array('id' => 3, 'title' => 'Docker cho lập trình viên', 'author' => 'Trần Minh Khôi', 'category' => 'DevOps', 'price' => 240000, 'stock' => 12),
        array('id' => 4, 'title' => 'Designing Data-Intensive Applications', 'author' => 'Martin Kleppmann', 'category' => 'Hệ thống phân tán', 'price' => 450000, 'stock' => 8),
        array('id' => 5, 'title' => 'Nhà giả kim', 'author' => 'Paulo Coelho', 'category' => 'Văn học', 'price' => 89000, 'stock' => 40),
        array('id' => 6, 'title' => 'Đắc nhân tâm', 'author' => 'Dale Carnegie', 'category' => 'Kỹ năng sống', 'price' => 95000, 'stock' => 35),
    );
}

$db = get_db_connection();
$conn = $db['conn'];
$flashMessage = '';
$flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db['connected']) {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $title = isset($_POST['title']) ? trim($_POST['title']) : '';
        $author = isset($_POST['author']) ? trim($_POST['author']) : '';
        $category = isset($_POST['category']) ? trim($_POST['category']) : '';
        $price = isset($_POST['price']) ? max(0, intval($_POST['price'])) : 0;
        $stock = isset($_POST['stock']) ? max(0, intval($_POST['stock'])) : 0;

        if ($title === '' || $author === '' || $category === '') {
            $flashType = 'error';
            $flashMessage = 'Vui lòng nhập đầy đủ Tên sách, Tác giả và Thể loại.';
        } else {
            $stmt = $conn->prepare('INSERT INTO books (title, author, category, price, stock) VALUES (?, ?, ?, ?, ?)');
            if ($stmt) {
                $stmt->bind_param('sssii', $title, $author, $category, $price, $stock);
                $ok = $stmt->execute();
                $stmt->close();
                if ($ok) {
                    header('Location: index.php?msg=added');
                    exit;
                }
            }
            $flashType = 'error';
            $flashMessage = 'Không thể thêm sách vào cơ sở dữ liệu.';
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
            }
            header('Location: index.php?msg=deleted');
            exit;
        }
    }
}

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
if ($msg === 'added') {
    $flashMessage = 'Đã thêm sách mới thành công.';
    $flashType = 'success';
} elseif ($msg === 'deleted') {
    $flashMessage = 'Đã xóa sách khỏi danh sách.';
    $flashType = 'success';
}

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$books = array();

if ($db['connected']) {
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $conn->prepare('SELECT id, title, author, category, price, stock FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ? ORDER BY id DESC');
        if ($stmt) {
            $stmt->bind_param('sss', $like, $like, $like);
            if ($stmt->execute()) {
                $stmt->bind_result($bId, $bTitle, $bAuthor, $bCategory, $bPrice, $bStock);
                while ($stmt->fetch()) {
                    $books[] = array(
                        'id'       => $bId,
                        'title'    => $bTitle,
                        'author'   => $bAuthor,
                        'category' => $bCategory,
                        'price'    => $bPrice,
                        'stock'    => $bStock,
                    );
                }
            }
            $stmt->close();
        }
    } else {
        $res = $conn->query('SELECT id, title, author, category, price, stock FROM books ORDER BY id DESC');
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $books[] = $row;
            }
            $res->free();
        }
    }
} else {
    $allSample = get_fallback_books();
    if ($search === '') {
        $books = $allSample;
    } else {
        foreach ($allSample as $item) {
            if (
                stripos($item['title'], $search) !== false ||
                stripos($item['author'], $search) !== false ||
                stripos($item['category'], $search) !== false
            ) {
                $books[] = $item;
            }
        }
    }
}

$serverSoftware = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : php_sapi_name();
$phpVersion = phpversion();
$mysqlVersionText = $db['connected'] ? ('MySQL ' . $db['mysql_version']) : 'Chế độ dữ liệu mẫu (chưa kết nối DB)';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bookstore — Cửa hàng sách</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div>
                <h1>Bookstore — Cửa hàng sách</h1>
                <p class="subtitle">Project PHP 5.6 + Nginx + MySQL 8 (CI/CD &amp; Docker Dev Environment)</p>
            </div>
            <div class="status-pill <?php echo $db['connected'] ? 'status-ok' : 'status-warn'; ?>">
                <?php echo $db['connected'] ? 'MySQL 8: Đã kết nối' : 'Fallback Mode (Offline DB)'; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="env-bar">
            <div class="env-card">
                <span class="env-label">Web Server</span>
                <strong class="env-value"><?php echo h($serverSoftware); ?></strong>
            </div>
            <div class="env-card">
                <span class="env-label">PHP Version</span>
                <strong class="env-value">PHP <?php echo h($phpVersion); ?></strong>
            </div>
            <div class="env-card">
                <span class="env-label">Database</span>
                <strong class="env-value"><?php echo h($mysqlVersionText); ?></strong>
            </div>
        </section>

        <?php if (!$db['connected']): ?>
            <div class="alert alert-warn">
                <strong>Lưu ý:</strong> Hiện chưa kết nối tới MySQL (<?php echo h($db['error']); ?>). Ứng dụng đang hiển thị dữ liệu sách mẫu.
            </div>
        <?php endif; ?>

        <?php if ($flashMessage !== ''): ?>
            <div class="alert <?php echo $flashType === 'error' ? 'alert-error' : 'alert-success'; ?>">
                <?php echo h($flashMessage); ?>
            </div>
        <?php endif; ?>

        <div class="layout-grid">
            <section class="card">
                <div class="card-header">
                    <h2>Danh sách sách (<?php echo count($books); ?>)</h2>
                    <form method="get" action="index.php" class="search-form">
                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm tên sách, tác giả, thể loại..."
                            value="<?php echo h($search); ?>"
                        />
                        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                        <?php if ($search !== ''): ?>
                            <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên sách</th>
                                <th>Tác giả</th>
                                <th>Thể loại</th>
                                <th class="num">Giá bán</th>
                                <th class="num">Tồn kho</th>
                                <?php if ($db['connected']): ?>
                                    <th class="actions">Thao tác</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($books)): ?>
                                <tr>
                                    <td colspan="<?php echo $db['connected'] ? 7 : 6; ?>" class="empty">
                                        Không tìm thấy cuốn sách nào phù hợp.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($books as $book): ?>
                                    <tr>
                                        <td><?php echo (int) $book['id']; ?></td>
                                        <td class="book-title"><?php echo h($book['title']); ?></td>
                                        <td><?php echo h($book['author']); ?></td>
                                        <td><span class="badge"><?php echo h($book['category']); ?></span></td>
                                        <td class="num price"><?php echo format_vnd($book['price']); ?></td>
                                        <td class="num"><?php echo (int) $book['stock']; ?></td>
                                        <?php if ($db['connected']): ?>
                                            <td class="actions">
                                                <form method="post" action="index.php" onsubmit="return confirm('Xóa sách này?');">
                                                    <input type="hidden" name="action" value="delete" />
                                                    <input type="hidden" name="id" value="<?php echo (int) $book['id']; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="card">
                <h2>Thêm sách mới</h2>
                <form method="post" action="index.php" class="add-form">
                    <input type="hidden" name="action" value="add" />
                    <div class="form-group">
                        <label for="title">Tên sách</label>
                        <input id="title" name="title" type="text" required placeholder="Ví dụ: Refactoring" />
                    </div>
                    <div class="form-group">
                        <label for="author">Tác giả</label>
                        <input id="author" name="author" type="text" required placeholder="Ví dụ: Martin Fowler" />
                    </div>
                    <div class="form-group">
                        <label for="category">Thể loại</label>
                        <input id="category" name="category" type="text" required placeholder="Ví dụ: Kỹ thuật phần mềm" />
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Giá (VNĐ)</label>
                            <input id="price" name="price" type="number" min="0" value="150000" required />
                        </div>
                        <div class="form-group">
                            <label for="stock">Số lượng</label>
                            <input id="stock" name="stock" type="number" min="0" value="10" required />
                        </div>
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary btn-block"
                        <?php echo $db['connected'] ? '' : 'disabled title="Cần kết nối MySQL để thêm dữ liệu"'; ?>
                    >
                        + Thêm sách vào kho
                    </button>
                </form>
            </aside>
        </div>
    </main>
</body>
</html>
