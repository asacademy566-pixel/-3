<?php
echo "<h2>قائمة الحضور</h2>";
echo "<pre>";
if (file_exists("attendance.txt")) {
    echo file_get_contents("attendance.txt");
} else {
    echo "لا يوجد بيانات حضور بعد.";
}
echo "</pre>";
?>
