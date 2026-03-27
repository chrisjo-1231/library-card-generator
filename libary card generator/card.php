<?php
$conn = new mysqli("localhost","root","","card");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM members WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>ID Card</title>

    <style>
        body {
            background: #eee;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: Arial;
        }

        .card {
            width: 3.375in;
            height: 2.125in;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .header {
            background: #c89b3c;
            color: white;
            text-align: center;
            padding: 5px;
            font-size: 12px;
        }

        .content {
            display: flex;
            padding: 5px;
        }

        .photo {
            width: 0.9in;
            height: 1.1in;
            border: 2px solid #c89b3c;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info {
            margin-left: 5px;
            font-size: 10px;
        }

        .info h3 {
            margin: 2px 0;
            font-size: 12px;
        }

        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 40px;
            background: linear-gradient(to right, #a52a2a, #d32f2f);
        }

        .signature {
            position: absolute;
            bottom: 5px;
            right: 10px;
            font-size: 8px;
            color: white;
        }

        /* 🔥 PRINT ONLY CARD */
        @media print {
            body * {
                visibility: hidden;
            }

            .card, .card * {
                visibility: visible;
            }

            .card {
                position: absolute;
                top: 0;
                left: 0;
                box-shadow: none;
            }

            button {
                display: none;
            }

            @page {
                size: 3.375in 2.125in;
                margin: 0;
            }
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

<div class="card" id="card">

    <div class="header">
        <b>GOVT HIGH SCHOOL</b><br>
        <small>Library Card</small>
    </div>

    <div class="content">
        <div class="photo">
            <img src="uploads/<?php echo $data['photo']; ?>">
        </div>

        <div class="info">
            <h3>ID CARD</h3>
            <p><b>Name:</b> <?php echo $data['name']; ?></p>
            <p><b>Course:</b> <?php echo $data['course']; ?></p>
            <p><b>Year:</b> <?php echo $data['year_level']; ?></p>
            <p><b>ID:</b> <?php echo $data['library_id']; ?></p>
        </div>
    </div>

    <div class="footer"></div>
    <div class="signature">Librarian</div>

</div>

<br>


<!-- DOWNLOAD BUTTON -->
<button onclick="downloadCard()">⬇️ Download Card</button>

<!-- JS LIBRARIES -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
function downloadCard() {
    const { jsPDF } = window.jspdf;

    html2canvas(document.querySelector("#card")).then(canvas => {
        const imgData = canvas.toDataURL("image/png");

        const pdf = new jsPDF({
            orientation: "landscape",
            unit: "in",
            format: [3.375, 2.125]
        });

        pdf.addImage(imgData, "PNG", 0, 0, 3.375, 2.125);
        pdf.save("library_card.pdf");
    });
}
</script>

</body>
</html>