<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM appointments WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
die("الموعد غير موجود.");
}

$appointment = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$donor_name = trim($_POST['donor_name']);
$phone = trim($_POST['phone']);
$email = trim($_POST['email']);
$donation_type = trim($_POST['donation_type']);
$appointment_date = trim($_POST['appointment_date']);
$appointment_time = trim($_POST['appointment_time']);
$status = trim($_POST['status']);
$note = trim($_POST['note']);

$update_sql = "
UPDATE appointments SET
donor_name = '$donor_name',
phone = '$phone',
email = '$email',
donation_type = '$donation_type',
appointment_date = '$appointment_date',
appointment_time = '$appointment_time',
status = '$status',
note = '$note'
WHERE id = $id
";

if ($conn->query($update_sql) === TRUE) {
header("Location: index.php");
exit;
} else {
echo "خطأ أثناء التعديل.";
}
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل الموعد</title>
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
<h1 class="page-title">تعديل موعد</h1>
<p class="subtitle">يمكنك تعديل بيانات هذا الموعد ثم حفظ التغييرات.</p>

<form method="post">
<div class="form-grid">
<div class="form-group">
<label>الاسم *</label>
<input type="text" name="donor_name" value="<?php echo htmlspecialchars($appointment['donor_name']); ?>">
</div>

<div class="form-group">
<label>رقم الجوال *</label>
<input type="text" name="phone" value="<?php echo htmlspecialchars($appointment['phone']); ?>">
</div>

<div class="form-group">
<label>البريد الإلكتروني</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($appointment['email']); ?>">
</div>

<div class="form-group">
<label>نوع التبرع *</label>
<select name="donation_type">
<option value="دم" <?php if($appointment['donation_type']=='دم') echo 'selected'; ?>>دم</option>
<option value="طعام" <?php if($appointment['donation_type']=='طعام') echo 'selected'; ?>>طعام</option>
<option value="ملابس" <?php if($appointment['donation_type']=='ملابس') echo 'selected'; ?>>ملابس</option>
</select>
</div>

<div class="form-group">
<label>تاريخ الموعد *</label>
<input type="date" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>">
</div>

<div class="form-group">
<label>وقت الموعد *</label>
<input type="time" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>">
</div>

<div class="form-group">
<label>الحالة</label>
<select name="status">
<option value="new" <?php if($appointment['status']=='new') echo 'selected'; ?>>جديد</option>
<option value="confirmed" <?php if($appointment['status']=='confirmed') echo 'selected'; ?>>مؤكد</option>
<option value="done" <?php if($appointment['status']=='done') echo 'selected'; ?>>مكتمل</option>
<option value="cancelled" <?php if($appointment['status']=='cancelled') echo 'selected'; ?>>ملغي</option>
</select>
</div>

<div class="form-group" style="grid-column: 1 / -1;">
<label>ملاحظات</label>
<textarea name="note"><?php echo htmlspecialchars($appointment['note']); ?></textarea>
</div>
</div>

<button type="submit" class="btn btn-primary">حفظ التعديلات</button>
<a href="index.php" class="btn btn-secondary">إلغاء / رجوع</a>
</form>
</div>
</div>

</body>
</html>
