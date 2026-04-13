<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>PHP CRUD App</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Student Management</h2>

<form action="insert.php" method="POST">

<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="mobile" placeholder="Mobile" required>

<button type="submit">Insert</button>

</form>

<h3>Search Student</h3>

<form action="search.php" method="GET">
<input type="text" name="keyword" placeholder="Enter name">
<button type="submit">Search</button>
</form>

<h3>All Students</h3>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Action</th>
</tr>

<?php
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>