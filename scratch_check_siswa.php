<?php
require_once 'app/config/database.php';
$res = db_fetch_all(db_query("SELECT nama, status FROM siswa"));
print_r($res);
