<?php
require_once 'db.php';

$sql = "SELECT * FROM appointments ORDER BY appointment_date, appointment_time";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مواعيد التبرع</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
<div class="title">نظام مواعيد التبرع</div>
<div class="links">
<a href="index.php">الصفحة الرئيسية</a>
<a href="add_appointment.php">إضافة موعد</a>
</div>
</div>

<div class="main">
<div class="card">
<h1 class="page-title">قائمة المواعيد</h1>
<p class="subtitle">يمكنك هنا استعراض المواعيد المسجلة، تعديلها أو حذفها.</p>

<a class="btn btn-primary" href="add_appointment.php">+ إضافة موعد جديد</a>

<div class="table-wrapper">
<table>
<tr>
<th>الاسم</th>
<th>الجوال</th>
<th>نوع التبرع</th>
<th>التاريخ</th>
<th>الوقت</th>
<th>الحالة</th>
<th>إجراءات</th>
</tr>
<?php if ($result && $result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['donor_name']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo htmlspecialchars($row['donation_type']); ?></td>
<td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
<td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
<td><?php echo htmlspecialchars($row['status']); ?></td>
<td class="actions">
<a class="btn btn-secondary btn-sm" href="edit_appointment.php?id=<?php echo $row['id']; ?>">تعديل</a>
<a class="btn btn-danger btn-sm"
href="delete_appointment.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('هل أنتِ متأكدة من حذف هذا الموعد؟');">
حذف
</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="7">لا توجد مواعيد حالياً.</td>
</tr>
<?php endif; ?>
</table>
</div>
</div>
</div>

</body>
</html>
