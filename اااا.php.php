<?php
// بيانات الاتصال بقاعدة البيانات
$servername = "localhost";
$username   = "db_user";   // اسم مستخدم قاعدة البيانات
$password   = "db_pass";   // كلمة المرور
$dbname     = "restaurant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// جلب كل الحجوزات
$sql = "SELECT * FROM reservations ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم الحجوزات</title>
<style>
body { font-family: Tahoma, sans-serif; background:#f5f5f5; padding:20px; }
h1 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:20px; background:#fff; }
th, td { padding:10px; border:1px solid #ddd; text-align:center; }
th { background:#333; color:#fff; }
a.delete { color:#fff; background:#e74c3c; padding:5px 10px; text-decoration:none; border-radius:4px; }
a.delete:hover { background:#c0392b; }
</style>
</head>
<body>

<h1>📋 قائمة الحجوزات</h1>

<table>
<tr>
  <th>#</th>
  <th>الاسم</th>
  <th>الهاتف</th>
  <th>التاريخ</th>
  <th>الوقت</th>
  <th>الأشخاص</th>
  <th>ملاحظات</th>
  <th>تاريخ الإدخال</th>
  <th>إجراء</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['date']}</td>
                <td>{$row['time']}</td>
                <td>{$row['guests']}</td>
                <td>{$row['notes']}</td>
                <td>{$row['created_at']}</td>
                <td><a class='delete' href='delete.php?id={$row['id']}' onclick=\"return confirm('هل أنت متأكد من حذف هذا الحجز؟');\">حذف</a></td>
             </tr>";
    }
} else {
    echo "<tr><td colspan='9'>لا توجد حجوزات حالياً.</td></tr>";
}
$conn->close();
?>
</table>

</body>
</html>
<?php
$servername = "localhost";
$username   = "db_user";
$password   = "db_pass";
$dbname     = "restaurant_db";

if (!isset($_GET['id'])) {
    die("معرّف الحجز مفقود");
}

$id = intval($_GET['id']);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: admin.php");
    exit;
} else {
    echo "❌ فشل الحذف: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
