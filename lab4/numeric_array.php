<?php

$name = ["Luận", "Tuấn", "Lan", "Thảo", "Hương", "Hải", "Đức", "Hùng", "Dũng", "Quang"];

echo "Tên của bạn là: " . $name[3] . "<br>";

$jobs = ["Lập trình viên", "Kỹ sư phần mềm", "Nhà phát triển web", "Chuyên gia dữ liệu", "Quản lý dự án", "Kiến trúc sư phần mềm", "Chuyên gia bảo mật", "Nhà phân tích hệ thống", "Kỹ sư DevOps", "Nhà phát triển ứng dụng di động"]; 

echo "nếu tui hong chịu code thì tôi sẽ quyết tâm trở thành $jobs[2] <br>";

foreach ($name as $ten) {
    echo "Tên của bạn là: " . $ten . "<br>";
}

array_push($jobs, "Lập trình viên");

foreach ($jobs as $job) {
    echo "Tôi muốn trở thành " . $job . "<br>";
}

$count = count($jobs);

echo "Số phần từ trong mảng là $count <br>";