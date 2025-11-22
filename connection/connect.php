<?php 

$host = "localhost";
$dbname = "wedding_records";
$username = "root";
$password = "";

try {
  $pdo = new PDO("mysql::host=$host;dbname=$dbname;", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  if(!$pdo) {
    echo "Connect is failed";
  }

} catch (PDOException $e) {
  die("Query failed:" . $e->getMessage());
}

?>