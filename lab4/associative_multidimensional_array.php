<?php

$person = array(
    "name" => "John",
    "age" => 25,
    "city" => "New York"
);


echo "Tên: " . $person["name"] . "<br>";
echo "Tuổi: " . $person["age"] . "<br>";
echo "Thành phố: " . $person["city"] . "<br>"; 


echo "Thông tin chi tiết:<br>";
foreach ($person as $key => $value) {
    echo $key . ": " . $value . "<br>";
}

$matrix = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);


echo "Mảng đa chiều:<br>";
for ($i = 0; $i < count($matrix); $i++) {
    for ($j = 0; $j < count($matrix[$i]); $j++) {
        echo $matrix[$i][$j] . " ";
    }
    echo "<br>";
}


$keys = array_keys($person);
echo "Các khóa của mảng kết hợp: ";
print_r($keys); 
echo "<br>";


$values = array_values($person);
echo "Các giá trị của mảng kết hợp: ";
print_r($values); 
echo "<br>";
?>