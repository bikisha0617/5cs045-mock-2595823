<?php
require __DIR__ . '/connect.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
	$title=$_POST['title'];
	$rating=$_POST['rating'];

	$sql="INSERT INTO exam_movies(title,rating) VALUES(:title,:rating)";

	$stmt=$pdo->prepare($sql);
	$stmt->execute([
		':title'=>$title,
		':rating'=>$rating,
	]);

	header("Location:index.php");
	exit();
}
?>