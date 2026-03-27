<?php
$conn = new mysqli("localhost","root","","card");

$result = $conn->query("SELECT * FROM members ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Library Card System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        h2 {
            text-align: center;
        }
        a.button {
            display: inline-block;
            padding: 10px 15px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        img {
            border-radius: 50%;
        }
    </style>
</head>
<body>

<div class="container">
    <nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Library Card System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        </div>
    </nav>


    <h2>📚 Library Members</h2>

    <a href="add.php" class="button">➕ Add Member</a>

    <table>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Course</th>
            <th>Year</th>
            <th>Library ID</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td>
                <img src="uploads/<?php echo $row['photo']; ?>" width="50">
            </td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><?php echo $row['year_level']; ?></td>
            <td><?php echo $row['library_id']; ?></td>
            <td>
                <a href="card.php?id=<?php echo $row['id']; ?>">🆔 View Card</a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>