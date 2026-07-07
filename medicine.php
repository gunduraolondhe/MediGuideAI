<?php
include "config.php";

if(isset($_POST['add'])){

    $name = $_POST['medicine_name'];
    $dosage = $_POST['dosage'];
    $time = $_POST['medicine_time'];

    $sql = "INSERT INTO medicine (medicine_name, dosage, medicine_time)
            VALUES ('$name', '$dosage', '$time')";

    mysqli_query($conn, $sql);
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM medicine WHERE id=$id");
}

$result = mysqli_query($conn, "SELECT * FROM medicine");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medicine Reminder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
<div class="logo"><h2>MediGuide AI</h2></div>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="medicine.php" class="active">Medicine</a></li>
<li><a href="chatbot.php">AI Chatbot</a></li>
<li><a href="tips.php">Health Tips</a></li>
<li><a href="about.php">About</a></li>
</ul>
</nav>

<section class="section">
<h2>Medicine Reminder System</h2>
</section>

<form method="POST">

<input type="text" name="medicine_name" placeholder="Medicine Name" required>

<input type="text" name="dosage" placeholder="Dosage (e.g. 500mg)" required>

<input type="time" name="medicine_time" required>

<button type="submit" name="add">Add Medicine</button>

</form>

<section class="section">

<h2>Your Medicines</h2>

<table>

<tr>
<th>Name</th>
<th>Dosage</th>
<th>Time</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['medicine_name']; ?></td>
<td><?php echo $row['dosage']; ?></td>
<td><?php echo $row['medicine_time']; ?></td>
<td>
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</section>

</body>
</html>