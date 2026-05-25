<?php
$db = new mysqli("localhost", "root", "", "webiste");
if($db->connect_error){
    die("Connection Failed: ". $db->connect_error);
}

$result = array();
$message = isset($_POST['message']) ? $_POST['message'] : null;
$from = isset($_POST['message']) ? $_POST['from'] : null;

if(!empty($message) && !empty($from)){
    $sql = "INSERT INTO `js` (`message`, `from`) VALUES ('".$message."', '".$from."');";
    $result['send_status'] = $db->query($sql);
}

// Print Messages

$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$items = $db->query("SELECT * FROM `js` WHERE`id` > " . $start);

while($row = $items->fetch_assoc()){
    $result['items'][] = $row;
}

$db->close();

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

echo json_encode($result);

?>