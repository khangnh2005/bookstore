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

function get_fallback_categories()
{
    return array(
        array('cat_id' => 'gk', 'cat_name' => 'Giáo Khoa'),
        array('cat_id' => 'kt', 'cat_name' => 'Kinh Tế'),
        array('cat_id' => 'nn', 'cat_name' => 'Ngoại Ngữ'),
        array('cat_id' => 'td', 'cat_name' => 'Từ Điển'),
        array('cat_id' => 'th', 'cat_name' => 'Tin Học'),
        array('cat_id' => 'vh', 'cat_name' => 'Văn Học'),
    );
}

function get_fallback_publishers()
{
    return array(
        array('pub_id' => 'gd', 'pub_name' => 'Giáo dục'),
        array('pub_id' => 'hcm', 'pub_name' => 'Tổng Hợp Hồ Chí Minh'),
        array('pub_id' => 'tn', 'pub_name' => 'Thanh Niên'),
        array('pub_id' => 'vh', 'pub_name' => 'Văn Học'),
        array('pub_id' => 'vhtt', 'pub_name' => 'Văn Hóa Thông Tin'),
    );
}

function get_fallback_books()
{
    return array(
        array(
            'book_id'     => 'td01',
            'book_name'   => 'Từ Điển mẫu câu tiếng Nhật',
            'description' => 'Tập hợp tất cả các mẫu câu tiếng Nhật. Phong phú, đầy đủ nhất.',
            'price'       => 450000,
            'img'         => 'td01.jpg',
            'cat_id'      => 'td',
            'cat_name'    => 'Từ Điển',
            'pub_id'      => 'gd',
            'pub_name'    => 'Giáo dục',
        ),
        array(
            'book_id'     => 'td02',
            'book_name'   => 'Từ Điển Kinh Doanh Và Tiếp Thị Hiện Đại',
            'description' => 'Trình bày các thuật ngữ đang sử dụng thịnh hành trong giao dịch kinh doanh và tiếp thị quốc tế.',
            'price'       => 195000,
            'img'         => 'td02.gif',
            'cat_id'      => 'td',
            'cat_name'    => 'Từ Điển',
            'pub_id'      => 'vhtt',
            'pub_name'    => 'Văn Hóa Thông Tin',
        ),
        array(
            'book_id'     => 'td03',
            'book_name'   => 'Đại Từ Điển Tiếng Việt (Bản mới 2010)',
            'description' => 'Công trình nghiên cứu kho tàng tiếng Việt đầy đặn, bổ sung nhiều từ ngữ và kiến thức văn hóa mới.',
            'price'       => 450000,
            'img'         => 'td03.jpg',
            'cat_id'      => 'td',
            'cat_name'    => 'Từ Điển',
            'pub_id'      => 'hcm',
            'pub_name'    => 'Tổng Hợp Hồ Chí Minh',
        ),
        array(
            'book_id'     => 'td04',
            'book_name'   => 'Từ điển y học sức khỏe bệnh lý Anh Anh Việt',
            'description' => 'Biên soạn để đáp ứng nhu cầu tra cứu và dịch thuật các tư liệu y khoa bằng tiếng Anh.',
            'price'       => 380000,
            'img'         => 'td04.jpg',
            'cat_id'      => 'td',
            'cat_name'    => 'Từ Điển',
            'pub_id'      => 'tn',
            'pub_name'    => 'Thanh Niên',
        ),
        array(
            'book_id'     => 'th01',
            'book_name'   => '100 thủ thuật với Excel 2010',
            'description' => '100 thủ thuật ứng với 100 bài tập thực hành được hướng dẫn, giải thích chi tiết.',
            'price'       => 54000,
            'img'         => 'th01.gif',
            'cat_id'      => 'th',
            'cat_name'    => 'Tin Học',
            'pub_id'      => 'hcm',
            'pub_name'    => 'Tổng Hợp Hồ Chí Minh',
        ),
        array(
            'book_id'     => 'th02',
            'book_name'   => 'Lập trình web bằng PHP 5.3 và cơ sở dữ liệu',
            'description' => 'Kiến thức về Session, Cookie, giỏ hàng trực tuyến, tìm kiếm và phân trang dữ liệu.',
            'price'       => 76000,
            'img'         => 'th02.jpg',
            'cat_id'      => 'th',
            'cat_name'    => 'Tin Học',
            'pub_id'      => 'hcm',
            'pub_name'    => 'Tổng Hợp Hồ Chí Minh',
        ),
        array(
            'book_id'     => 'th03',
            'book_name'   => 'Lập trình web bằng PHP 5.3 và cơ sở dữ liệu MySQL 5.1 (Tập 1)',
            'description' => 'Hướng dẫn cài đặt môi trường Web bằng PHP, MySQL và Apache cùng các kiến thức SQL căn bản.',
            'price'       => 76000,
            'img'         => 'th03.jpg',
            'cat_id'      => 'th',
            'cat_name'    => 'Tin Học',
            'pub_id'      => 'hcm',
            'pub_name'    => 'Tổng Hợp Hồ Chí Minh',
        ),
        array(
            'book_id'     => 'th06',
            'book_name'   => 'Quản Trị Windows Server 2008 - Tập 2',
            'description' => 'Hướng dẫn quản trị hệ thống, Windows Firewall, Server Core và công nghệ ảo hóa.',
            'price'       => 62000,
            'img'         => 'th06.jpg',
            'cat_id'      => 'th',
            'cat_name'    => 'Tin Học',
            'pub_id'      => 'hcm',
            'pub_name'    => 'Tổng Hợp Hồ Chí Minh',
        ),
        array(
            'book_id'     => 'th07',
            'book_name'   => 'Kỹ Thuật Lập Trình C - Cơ Sở Và Nâng Cao',
            'description' => 'Giáo trình lập trình C từ cơ bản đến nâng cao: con trỏ, cấu trúc, tập tin và đồ họa.',
            'price'       => 72000,
            'img'         => 'th07.jpg',
            'cat_id'      => 'th',
            'cat_name'    => 'Tin Học',
            'pub_id'      => 'tn',
            'pub_name'    => 'Thanh Niên',
        ),
        array(
            'book_id'     => 'th88',
            'book_name'   => 'Sách giáo khoa lớp 10',
            'description' => 'Tài liệu học tập bộ môn Giáo khoa dành cho học sinh lớp 10.',
            'price'       => 30000,
            'img'         => 'th18.jpg',
            'cat_id'      => 'gk',
            'cat_name'    => 'Giáo Khoa',
            'pub_id'      => 'gd',
            'pub_name'    => 'Giáo dục',
        ),
    );
}

$db = get_db_connection();
$conn = $db['conn'];
$flashMessage = '';
$flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db['connected']) {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $bookId = isset($_POST['book_id']) ? trim($_POST['book_id']) : '';
        $bookName = isset($_POST['book_name']) ? trim($_POST['book_name']) : '';
        $catId = isset($_POST['cat_id']) ? trim($_POST['cat_id']) : '';
        $pubId = isset($_POST['pub_id']) ? trim($_POST['pub_id']) : '';
        $price = isset($_POST['price']) ? max(0, intval($_POST['price'])) : 0;
        $img = isset($_POST['img']) ? trim($_POST['img']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';

        if ($img === '') {
            $img = 'default.jpg';
        }

        if ($bookId === '' || $bookName === '' || $catId === '' || $pubId === '') {
            $flashType = 'error';
            $flashMessage = 'Vui lòng nhập đầy đủ Mã sách, Tên sách, Thể loại và Nhà xuất bản.';
        } elseif (strlen($bookId) > 15) {
            $flashType = 'error';
            $flashMessage = 'Mã sách tối đa 15 ký tự.';
        } else {
            $stmt = $conn->prepare('INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
            if ($stmt) {
                $stmt->bind_param('sssisss', $bookId, $bookName, $description, $price, $img, $pubId, $catId);
                $ok = $stmt->execute();
                $errno = $stmt->errno;
                $stmt->close();
                if ($ok) {
                    header('Location: index.php?msg=added');
                    exit;
                }
                $flashType = 'error';
                if ($errno === 1062) {
                    $flashMessage = 'Mã sách đã tồn tại, vui lòng chọn mã khác.';
                } else {
                    $flashMessage = 'Không thể thêm sách vào cơ sở dữ liệu.';
                }
            } else {
                $flashType = 'error';
                $flashMessage = 'Lỗi chuẩn bị câu lệnh SQL.';
            }
        }
    } elseif ($action === 'delete') {
        $bookId = isset($_POST['book_id']) ? trim($_POST['book_id']) : '';
        if ($bookId !== '') {
            $stmt = $conn->prepare('DELETE FROM book WHERE book_id = ?');
            if ($stmt) {
                $stmt->bind_param('s', $bookId);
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
$filterCat = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$filterPub = isset($_GET['pub']) ? trim($_GET['pub']) : '';

$categories = array();
$publishers = array();
$books = array();
$totalBooksCount = 0;

if ($db['connected']) {
    $catRes = $conn->query('SELECT cat_id, cat_name FROM category ORDER BY cat_name ASC');
    if ($catRes) {
        while ($row = $catRes->fetch_assoc()) {
            $categories[] = $row;
        }
        $catRes->free();
    }

    $pubRes = $conn->query('SELECT pub_id, pub_name FROM publisher ORDER BY pub_name ASC');
    if ($pubRes) {
        while ($row = $pubRes->fetch_assoc()) {
            $publishers[] = $row;
        }
        $pubRes->free();
    }

    $countRes = $conn->query('SELECT COUNT(*) AS cnt FROM book');
    if ($countRes) {
        $countRow = $countRes->fetch_assoc();
        if ($countRow && isset($countRow['cnt'])) {
            $totalBooksCount = (int) $countRow['cnt'];
        }
        $countRes->free();
    }

    $sql = 'SELECT b.book_id, b.book_name, b.description, b.price, b.img, b.cat_id, c.cat_name, b.pub_id, p.pub_name '
         . 'FROM book b '
         . 'LEFT JOIN category c ON b.cat_id = c.cat_id '
         . 'LEFT JOIN publisher p ON b.pub_id = p.pub_id';

    $where = array();
    $types = '';
    $params = array();

    if ($search !== '') {
        $where[] = '(b.book_id LIKE ? OR b.book_name LIKE ? OR c.cat_name LIKE ? OR p.pub_name LIKE ?)';
        $like = '%' . $search . '%';
        $types .= 'ssss';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($filterCat !== '') {
        $where[] = 'b.cat_id = ?';
        $types .= 's';
        $params[] = $filterCat;
    }
    if ($filterPub !== '') {
        $where[] = 'b.pub_id = ?';
        $types .= 's';
        $params[] = $filterPub;
    }

    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY b.book_id ASC';

    if (empty($params)) {
        $res = $conn->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $books[] = $row;
            }
            $res->free();
        }
    } else {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $bindArgs = array($types);
            foreach ($params as $k => $v) {
                $bindArgs[] = &$params[$k];
            }
            call_user_func_array(array($stmt, 'bind_param'), $bindArgs);
            if ($stmt->execute()) {
                $stmt->bind_result($bId, $bName, $bDesc, $bPrice, $bImg, $bCatId, $bCatName, $bPubId, $bPubName);
                while ($stmt->fetch()) {
                    $books[] = array(
                        'book_id'     => $bId,
                        'book_name'   => $bName,
                        'description' => $bDesc,
                        'price'       => $bPrice,
                        'img'         => $bImg,
                        'cat_id'      => $bCatId,
                        'cat_name'    => $bCatName,
                        'pub_id'      => $bPubId,
                        'pub_name'    => $bPubName,
                    );
                }
            }
            $stmt->close();
        }
    }
} else {
    $categories = get_fallback_categories();
    $publishers = get_fallback_publishers();
    $allSample = get_fallback_books();
    $totalBooksCount = count($allSample);

    foreach ($allSample as $item) {
        if ($filterCat !== '' && $item['cat_id'] !== $filterCat) {
            continue;
        }
        if ($filterPub !== '' && $item['pub_id'] !== $filterPub) {
            continue;
        }
        if ($search !== '') {
            $matched = (
                stripos($item['book_id'], $search) !== false ||
                stripos($item['book_name'], $search) !== false ||
                stripos($item['cat_name'], $search) !== false ||
                stripos($item['pub_name'], $search) !== false
            );
            if (!$matched) {
                continue;
            }
        }
        $books[] = $item;
    }
}

$serverSoftware = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : php_sapi_name();
$phpVersion = phpversion();
$mysqlSummary = $db['connected']
    ? ('MySQL ' . $db['mysql_version'] . ' (' . $totalBooksCount . ' sách · ' . count($categories) . ' thể loại · ' . count($publishers) . ' NXB)')
    : ('Dữ liệu mẫu (' . $totalBooksCount . ' sách · ' . count($categories) . ' thể loại · ' . count($publishers) . ' NXB)');
$hasActiveFilter = ($search !== '' || $filterCat !== '' || $filterPub !== '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bookstore — Quản lý kho sách</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div>
                <h1>Bookstore 123 — Quản lý kho sách </h1>
                <p class="subtitle">Project PHP 5.6 + Nginx + MySQL 8 (Database bookstore: book, category, publisher)</p>
            </div>
            <div class="status-pill status-ok">
                <?php echo $db['connected'] ? 'MySQL 8: Đã kết nối' : 'Dữ liệu mẫu: Đang hoạt động'; ?>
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
                <strong class="env-value"><?php echo h($mysqlSummary); ?></strong>
            </div>
        </section>

        <?php if ($flashMessage !== ''): ?>
            <div class="alert <?php echo $flashType === 'error' ? 'alert-error' : 'alert-success'; ?>">
                <?php echo h($flashMessage); ?>
            </div>
        <?php endif; ?>

        <div class="layout-grid<?php echo $db['connected'] ? '' : ' layout-single'; ?>">
            <section class="card">
                <div class="card-header">
                    <h2>Danh sách sách (<?php echo count($books); ?>)</h2>
                    <form method="get" action="index.php" class="search-form">
                        <input
                            type="text"
                            name="q"
                            placeholder="Tìm mã, tên sách, thể loại, NXB..."
                            value="<?php echo h($search); ?>"
                        />
                        <select name="cat" aria-label="Lọc theo thể loại">
                            <option value="">-- Tất cả thể loại --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option
                                    value="<?php echo h($cat['cat_id']); ?>"
                                    <?php echo $filterCat === $cat['cat_id'] ? 'selected' : ''; ?>
                                >
                                    <?php echo h($cat['cat_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="pub" aria-label="Lọc theo nhà xuất bản">
                            <option value="">-- Tất cả NXB --</option>
                            <?php foreach ($publishers as $pub): ?>
                                <option
                                    value="<?php echo h($pub['pub_id']); ?>"
                                    <?php echo $filterPub === $pub['pub_id'] ? 'selected' : ''; ?>
                                >
                                    <?php echo h($pub['pub_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Lọc / Tìm</button>
                        <?php if ($hasActiveFilter): ?>
                            <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Tên sách &amp; Mô tả</th>
                                <th>Thể loại</th>
                                <th>Nhà xuất bản</th>
                                <th>Ảnh</th>
                                <th class="num">Giá bán</th>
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
                                        <td><code class="code-id"><?php echo h($book['book_id']); ?></code></td>
                                        <td>
                                            <div class="book-title"><?php echo h($book['book_name']); ?></div>
                                            <?php if (!empty($book['description'])): ?>
                                                <div class="book-desc"><?php echo h($book['description']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge">
                                                <?php echo h($book['cat_name'] !== null ? $book['cat_name'] : $book['cat_id']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo h($book['pub_name'] !== null ? $book['pub_name'] : $book['pub_id']); ?></td>
                                        <td><span class="img-name"><?php echo h($book['img']); ?></span></td>
                                        <td class="num price"><?php echo format_vnd($book['price']); ?></td>
                                        <?php if ($db['connected']): ?>
                                            <td class="actions">
                                                <form method="post" action="index.php" onsubmit="return confirm('Xóa sách này?');">
                                                    <input type="hidden" name="action" value="delete" />
                                                    <input type="hidden" name="book_id" value="<?php echo h($book['book_id']); ?>" />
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

            <?php if ($db['connected']): ?>
                <aside class="card">
                    <h2>Thêm sách mới</h2>
                    <form method="post" action="index.php" class="add-form">
                        <input type="hidden" name="action" value="add" />
                        <div class="form-row">
                            <div class="form-group">
                                <label for="book_id">Mã sách (tối đa 15 ký tự)</label>
                                <input id="book_id" name="book_id" type="text" maxlength="15" required placeholder="VD: th99" />
                            </div>
                            <div class="form-group">
                                <label for="price">Giá bán (VNĐ)</label>
                                <input id="price" name="price" type="number" min="0" value="120000" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="book_name">Tên sách</label>
                            <input id="book_name" name="book_name" type="text" maxlength="250" required placeholder="VD: Lập trình Docker thực chiến" />
                        </div>
                        <div class="form-group">
                            <label for="cat_id">Thể loại</label>
                            <select id="cat_id" name="cat_id" required>
                                <option value="">-- Chọn thể loại --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo h($cat['cat_id']); ?>">
                                        <?php echo h($cat['cat_name']); ?> (<?php echo h($cat['cat_id']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pub_id">Nhà xuất bản</label>
                            <select id="pub_id" name="pub_id" required>
                                <option value="">-- Chọn nhà xuất bản --</option>
                                <?php foreach ($publishers as $pub): ?>
                                    <option value="<?php echo h($pub['pub_id']); ?>">
                                        <?php echo h($pub['pub_name']); ?> (<?php echo h($pub['pub_id']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="img">Tên file ảnh (tùy chọn)</label>
                            <input id="img" name="img" type="text" maxlength="50" placeholder="default.jpg" />
                        </div>
                        <div class="form-group">
                            <label for="description">Mô tả sách (tùy chọn)</label>
                            <textarea id="description" name="description" rows="3" placeholder="Mô tả ngắn nội dung sách..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            + Thêm sách vào kho
                        </button>
                    </form>
                </aside>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
