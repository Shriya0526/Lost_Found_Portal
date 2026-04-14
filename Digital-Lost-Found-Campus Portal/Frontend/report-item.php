<?php
session_start(); 
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "components/header.php";
include "database/db.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $location = $_POST['location'];

    $type = isset($_POST['type']) ? $_POST['type'] : '';
    if ($type != 'lost' && $type != 'found') {
        echo "<script>alert('Please select Lost or Found');</script>";
        exit();
    }

    $category = $_POST['category'];
    if ($category == "Other") {
        $category = $_POST['other_category'];
    }

    $user = $_SESSION['user']['id'];

    $contact = $_POST['contact'] ?? '';
    $datetime = $_POST['datetime'] ?? '';

    $date_found = null;
    if (!empty($datetime)) {
        $date_found = date("Y-m-d H:i:s", strtotime($datetime));
    }

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "uploads/items/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($tmp, $folder . $image);

    $stmt = mysqli_prepare($conn, "INSERT INTO items1 
        (user_id, name, description, image, location, type, category, date_found, reporter_contact) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt,
        "issssssss",
        $user,
        $name,
        $desc,
        $image,
        $location,
        $type,
        $category,
        $date_found,
        $contact
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Item reported successfully');window.location='search.php';</script>";
    } else {
        echo "<script>alert('Error while saving item');</script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Report Lost Item</title>

    <style>
        /* ===== BACKGROUND ===== */
        body {
            margin: 0;
            font-family: Poppins;
            background: radial-gradient(circle at top, #0a0f2c, #020617);
            color: white;
        }

        /* ANIMATION BG */
        #bgCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 900px;
            margin: 50px auto;
        }

        /* CARD */
        .card {
            background: #111827;
            padding: 30px;
            border-radius: 15px;
        }

        /* HEADINGS */
        h1 {
            text-align: center;
        }

        p {
            text-align: center;
            color: #9ca3af;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* INPUTS */
        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #6a5cff;
            background: #020617;
            color: white;
        }

        textarea {
            grid-column: span 2;
        }

        /* OTHER CATEGORY */
        #otherCategory {
            display: none;
            transition: 0.3s;
        }

        /* UPLOAD */
        .upload-box {
            border: 2px dashed #6a5cff;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            margin-top: 15px;
        }

        /* BUTTON */
        button {
            margin-top: 20px;
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #ff3b3b, #ff6b6b);
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
        }

        /* TIPS */
        .tips {
            margin-top: 30px;
            background: #1f2937;
            padding: 20px;
            border-radius: 15px;
        }

        .tips h3 {
            color: #ff4d4d;
        }
    </style>

</head>

<body>

    <canvas id="bgCanvas"></canvas>

    <div class="container">

        <h1>Report Lost Item</h1>
        <p>Help us help you find your lost belongings</p>

        <form method="POST" enctype="multipart/form-data" class="card">

            <h3>Personal Information</h3>
            <div class="grid">
                <input name="fullname" placeholder="Full Name" required>
                <input name="student_id" placeholder="Student ID" required>
            </div>

            <h3>Item Information</h3>
            <div class="grid">

                <input name="name" placeholder="Item Name" required>

                <!-- TYPE -->
                <select name="type" required>
                    <option value="">Select Type</option>
                    <option value="lost">Lost Item</option>
                    <option value="found">Found Item</option>
                </select>

                <!-- CATEGORY -->
                <select name="category" id="category" onchange="checkCategory()" required>
                    <option value="">Select Category</option>
                    <option>Electronics</option>
                    <option>Bags</option>
                    <option>Books</option>
                    <option>Other</option>
                </select>

                <!-- OTHER CATEGORY -->
                <input type="text" name="other_category" id="otherCategory"
                    placeholder="Enter category">

                <textarea name="description" placeholder="Detailed Description"></textarea>

            </div>

            <h3>Location & Time</h3>
            <div class="grid">
                <input name="location" placeholder="Last Seen Location" required>
                <input type="datetime-local" name="datetime">
            </div>

            <h3>Contact</h3>
            <input name="contact" placeholder="Email or Phone">

            <div class="upload-box">
                <p>Click to upload image</p>
                <input type="file" name="image" required>
            </div>

            <button name="submit">Submit Lost Item Report</button>

        </form>

        <!-- TIPS -->
        <div class="tips">
            <h3>Tips for Reporting Lost Items</h3>
            <ul>
                <li>Be specific about item features</li>
                <li>Include location and time</li>
                <li>Upload clear images</li>
                <li>Check email regularly</li>
            </ul>
        </div>

    </div>

    <script>
        /* CATEGORY SHOW/HIDE */
        function checkCategory() {
            let cat = document.getElementById("category").value;
            let other = document.getElementById("otherCategory");

            if (cat === "Other") {
                other.style.display = "block";
            } else {
                other.style.display = "none";
                other.value = "";
            }
        }

        /* BACKGROUND ANIMATION */
        const canvas = document.getElementById("bgCanvas");
        const ctx = canvas.getContext("2d");

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        let points = [];
        for (let i = 0; i < 70; i++) {
            points.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                dx: Math.random() * 0.5,
                dy: Math.random() * 0.5
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            points.forEach(p => {
                p.x += p.dx;
                p.y += p.dy;

                if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.dy *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, 2, 0, Math.PI * 2);
                ctx.fillStyle = "#a855f7";
                ctx.fill();
            });

            requestAnimationFrame(animate);
        }
        animate();
    </script>

</body>

</html>