<?php
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Method not allowed.']); exit; }
$name=trim($_POST['name']??'');$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$phone=trim($_POST['phone']??'');$experience=trim($_POST['experience']??'');$date=trim($_POST['date']??'');$travellers=(int)($_POST['travellers']??0);$message=trim($_POST['message']??'');
if(!$name||!$email||!$experience||!$date||$travellers<1){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Please complete all required fields.']);exit;}
try{$pdo=new PDO('mysql:host=127.0.0.1;dbname=misozi_safari;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$q=$pdo->prepare('INSERT INTO booking_requests (name,email,phone,experience,travel_date,travellers,message) VALUES (?,?,?,?,?,?,?)');$q->execute([$name,$email,$phone,$experience,$date,$travellers,$message]);echo json_encode(['success'=>true,'message'=>"Thanks, $name. Your request was saved; our team will be in touch shortly."]);}catch(Throwable $e){http_response_code(500);echo json_encode(['success'=>false,'message'=>'We could not save your request. Please email info@misozisafaris.com.']);}
?>
