<!DOCTYPE html>
<html>
<meta charset="UTF-8">
 <!--เอาไว้เพื่อให้สามารถแสดงผลภาษาไทยได้-->
<body>
<?php
$student_name = 'Raksina Prempredakul';
$student_id = '6830202388';
$student_major = 'Digital Science and Technology';
$student_Gender = 'Female';
$year_of_birth = 2006;
$age = date('Y') - $year_of_birth; //ตัวแปร dahe('Y') จะคืนค่าปีปัจจุบันเป็นตัวเลข 4 หลัก เช่น 2024 และเราจะนำมาลบกับปีเกิดเพื่อหาค่าอายุ

echo "Student Name: $student_name <br>
Student ID: $student_id <br>
Student Major: $student_major <br>
Student Year of Birth: $year_of_birth <br><hr>";

if ($age > 20)
{
    echo "อายุ: $age ปี คุณเป็นผู้ใหญ่";
}
else if ($age < 20)
{
    echo "อายุ: $age ปี คุณยังไม่บรรลุนิติภาวะ";
}
else
{
    echo "อายุ: $age ปี คุณบรรลุนิติภาวะ";
}


if ($student_Gender != 'Female' and $student_Gender != 'Male')
{
    echo "<br>เพศ: $student_Gender คุณไม่ได้ระบุเพศ";
}
else if ($student_Gender == 'Female')
{
    echo "<br>เพศ: $student_Gender คุณเป็นผู้หญิง";
}
else
{
    echo "<br>เพศ: $student_Gender คุณเป็นผู้ชาย";
}


echo "<br>Generation: ";

switch (true) //ใช้ true เพื่อให้สามารถใช้เงื่อนไขใน case ได้ เพราะ switch จะตรวจสอบค่าของ case กับค่าของ switch ซึ่งในที่นี้เราต้องการตรวจสอบเงื่อนไขของปีเกิด
{
    case ($year_of_birth >= 1946 and $year_of_birth <= 1964):
        echo "Baby Boomers";
        break;
    case ($year_of_birth >= 1965 and $year_of_birth <= 1980):
        echo "Gen X";
        break;
    case ($year_of_birth >= 1981 and $year_of_birth <= 1996):
        echo "Gen Y";
        break;
    case ($year_of_birth >= 1997 and $year_of_birth <= 2012):
        echo "Gen Z";
        break;
    case ($year_of_birth >= 2013 and $year_of_birth <= 2024):
        echo "Gen Alpha";
        break;
    default:
        echo "คุณเกิดปีอื่นๆ";
}
?>
</body>
</html>
