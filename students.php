<?php
$students = array (
    array("name" => "sara", "grade" => 95, "age" => 20),
    array("name" => "leen", "grade" => 85, "age" => 22),
    array("name" => "malak", "grade" => 72, "age" => 21),
    array("name" => "nada", "grade" => 64, "age" => 19),
    array("name" => "rahaf", "grade" => 55, "age" => 23),
);
//var_dump($students);//
function calculateStatus($grade) {
    if ($grade > 0 && $grade <= 100) {
        if ($grade >= 90) {
              echo "excellent";
        } elseif ($grade >= 80) {
              echo "very good";
        } elseif ($grade >= 70) {
              echo "good";
        } elseif ($grade >= 60) {
              echo "acceptable";
        } else {
              echo "fail";
        }
    }
};
//calculateStatus(85);//
$grades0 = array_column($students, 'grade');
$max_grade = max($grades0);
$min_grade = min($grades0);
$avg_grade = array_sum($grades0) / count($students);
$pass_count = 0;
foreach ($students as $student){
    if ($student['grade'] >= 60) {
        $pass_count++;
    }
}
//var_dump($max_grade, $min_grade, $avg_grade, $pass_count);//
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> Assignment 1</title>
</head>
<body>
    <h2>جدول بيانات الطلاب</h2>
    <table border="1">
        <thead>
            <tr>
                <th> اسم الطالب </th>
                <th> درجة الطالب </th>
                <th> حالة الطالب </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['grade']; ?></td>
                <td><?php calculateStatus($student['grade']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <hr>
    <h3>الإحصائيات العامة:</h3>
    <p>أعلى درجة: <?php echo $max_grade; ?></p>
    <p>أقل درجة: <?php echo $min_grade; ?></p>
    <p>متوسط الدرجات: <?php echo $avg_grade; ?></p>
    <p>عدد الناجحين: <?php echo $pass_count; ?></p>
</body>
</html>
