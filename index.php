<?php
require 'connect.php';

$stmt=$pdo->query()('SELECT * FROM exam_movies');
$book=$stmt->fetch_all();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><h1>Movies</h1></title>
</head>
<body>
<form id="fo">
	<lable for="mtitle">Title:</lable></br>
	<input type="text" id="mtitle" name="mtitle">
	<lable for "mrating">Rating:</lable></br>
	<input type="">
	<input type="button" onclick="alert('Submitted')" value="Click">
</form>
<div id ="ca">
	<?php foreach($book as $b)?>;
<div class="card"><p>Title:<?php htmlspecialchars($b['title'])?></p></div>;
<div class="card"><p>Rating:<?php htmlspecialchars($b['rating'])?></p></div>;
<?php endforeach()?>;
</div>
</body>
</html>