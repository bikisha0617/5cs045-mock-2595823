<?php
require __DIR__ . '/connect.php';

$sql="SELECT * FROM exam_movies";

$stmt=$pdo->query($sql);

$exam_movies=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="style.css">
	<title>Index</title>
</head>
<body>
	<h1>Exam_Movies</h1>
	<form action="insert.php" method="post" >
		<label>Title:</label>
		<input type="text" name="title">

		<label>Rating:</label>
		<select name="rating">
		  <option value="1">1</option>
		  <option value="2">2</option>
		  <option value="3">3</option>
		  <option value="4">4</option>
		  <option value="5">5</option>
		</select>

		<button value="submit">SUBMIT</button>
	</form>

	<?php foreach($exam_movies as $movies): ?>
		<div class="card">
			Title:<?= htmlspecialchars($movies['title'])?><br>
			Rating:<?= htmlspecialchars($movies['rating'])?>
		</div>
	<?php endforeach; ?>
</body>
</html>