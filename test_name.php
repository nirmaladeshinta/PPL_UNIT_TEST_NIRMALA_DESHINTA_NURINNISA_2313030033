<?php
//File: test_name.php
require_once "Validator.php";

//Test Case 1: Nama valid
try{ 
    $result = validateName("Nirmala Deshinta Nurinnisa");
    echo "PASS: Nama 'Nirmala Deshinta Nurinnisa' diterima\n";
} catch (Exception $e) {
 echo "FAIL : Nama 'Nirmala Deshinta Nurinnisa' ditolak. Error:" . $e->getMessage() . "\n";
}

//Test Case 2: Nama mengandung angka
try {
    $result = validateName("Nirmala27");
    echo "FAIL: Nama 'Nirmala27' seharusnya ditolak\n.";
} catch (Exception $e) {
    echo "PASS: Nama 'Nirmala27' ditolak. Error: "
. $e->getMessage() . "\n";
}

//Test Case 3: Nama kosong
try {
    $result = validateName("");
    echo "FAIL: Nama kosong seharusnya ditolak\n";
} catch (Exception $e) {
    echo "PASS: Nama kosong ditolak. Error:" . $e->getMessage() . "\n";
}
