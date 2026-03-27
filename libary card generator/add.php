<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
    <style>
        body {
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
       
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
                background-color: #f0f0f0;
            padding: 20px;
            border-radius: 5px;
    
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
    
    <form action="save.php" method="POST" enctype="multipart/form-data">
        <h1>Library Card Generator</h1>
        <input type="text" name="name" placeholder="Full Name">
        <input type="text" name="course" placeholder="Course">
        <input type="text" name="year" placeholder="Year">
        <input type="file" name="photo">
        <button type="submit">Save</button>
    </form>
</body>
</html>