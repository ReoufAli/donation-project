<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$donor_name = trim($_POST['donor_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$donation_type = trim($_POST['donation_type'] ?? '');
$appointment_date = trim($_POST['appointment_date'] ?? '');
$appointment_time = trim($_POST['appointment_time'] ?? '');
$note = trim($_POST['note'] ?? '');

if ($donor_name === '' || $phone === '' || $donation_type === '' ||
$appointment_date === '' || $appointment_time === '') {
$error = 'الرجاء تعبئة جميع الحقول المطلوبة.';
} else {
$sql = "
INSERT INTO appointments
(donor_name, phone, email, donation_type, appointment_date, appointment_time, status, note)
VALUES
('$donor_name', '$phone', '$email', '$donation_type', '$appointment_date', '$appointment_time', 'new', '$note')
";

if ($conn->query($sql) === TRUE) {
header('Location: index.php');
exit;
} else {
$error = 'حدث خطأ أثناء حفظ الموعد.';
}
}
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة موعد تبرع</title>
<link rel="stylesheet" href="style.css">
<script>
function validateForm() {
const name = document.getElementById('donor_name').value.trim();
const phone = document.getElementById('phone').value.trim();
const type = document.getElementById('donation_type').value;
const date = document.getElementById('appointment_date').value;
const time = document.getElementById('appointment_time').value;

if (!name || !phone || !type || !date || !time) {
alert('الرجاء تعبئة الحقول المطلوبة.');
return false;
}
return true;
}
</script>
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
<h1 class="page-title">إضافة موعد جديد</h1>
<p class="subtitle">أدخلي بيانات المتبرع وموعد التبرع، ثم اضغطي حفظ.</p>

<?php if ($error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="post" onsubmit="return validateForm();">
<div class="form-grid">
<div class="form-group">
<label>الاسم *</label>
<input type="text" name="donor_name" id="donor_name">
</div>

<div class="form-group">
<label>رقم الجوال *</label>
<input type="text" name="phone" id="phone">
</div>

<div class="form-group">
<label>البريد الإلكتروني</label>
<input type="email" name="email">
</div>

<div class="form-group">
<label>نوع التبرع *</label>
<select name="donation_type" id="donation_type">
<option value="">-- اختر نوع التبرع --</option>
<option value="دم">دم</option>
<option value="طعام">طعام</option>
<option value="ملابس">ملابس</option>
</select>
</div>

<div class="form-group">
<label>تاريخ الموعد *</label>
<input type="date" name="appointment_date" id="appointment_date">
</div>

<div class="form-group">
<label>وقت الموعد *</label>
<input type="time" name="appointment_time" id="appointment_time">
</div>

<div class="form-group" style="grid-column: 1 / -1;">
<label>ملاحظات</label>
<textarea name="note" rows="3"></textarea>
</div>
</div>

<button type="submit" class="btn btn-primary">حفظ الموعد</button>
<a href="index.php" class="btn btn-secondary">إلغاء / رجوع</a>
</form>
</div>
</div>

</body>
</html>
