<?php
// Tổng số sách
$totalBooks = 100;

// Số sách mỗi trang
$booksPerPage = 10;

// Tính tổng số trang
$totalPages = ceil($totalBooks / $booksPerPage);

// Lấy số trang hiện tại từ URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Đảm bảo số trang hợp lệ
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

// Tính vị trí bắt đầu
$start = ($page - 1) * $booksPerPage;

// CSS
echo "
<style>
    table {
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }
    th {
        background-color: #f2f2f2;
    }
    th:nth-child(1) { width: 60px; }
    th:nth-child(2) { width: 200px; }
    th:nth-child(3) { width: 300px; }
    .pagination {
        margin-top: 15px;
        text-align: center;
    }
    .pagination a {
        text-decoration: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        margin: 0 2px;
        background: #f9f9f9;
        color: #333;
        border-radius: 4px;
    }
    .pagination a:hover {
        background: #007BFF;
        color: white;
    }
    .pagination span.current {
        padding: 6px 12px;
        border: 1px solid #007BFF;
        margin: 0 2px;
        background: #007BFF;
        color: white;
        border-radius: 4px;
        font-weight: bold;
    }
</style>
";

// Tiêu đề
echo "<h2>Danh sách sách</h2>";

// Bảng
echo "<table>";
echo "<tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
      </tr>";

for ($i = $start + 1; $i <= min($start + $booksPerPage, $totalBooks); $i++) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>Tensach$i</td>";
    echo "<td>Noidung$i</td>";
    echo "</tr>";
}
echo "</table>";

// Nút phân trang số
echo "<div class='pagination'>";
for ($i = 1; $i <= $totalPages; $i++) {
    if ($i == $page) {
        echo "<span class='current'>$i</span>";
    } else {
        echo "<a href='?page=$i'>$i</a>";
    }
}
echo "</div>";
?>
