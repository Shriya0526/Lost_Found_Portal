<?php
session_start();
include "database/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "components/header.php";

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$uploadedItem = null;
$matches = [];
$totalMatches = 0;
$topScore = 0;
$uploadError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['find_match'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $uploadedImage = "";

    if ($name === '' || $description === '' || $category === '' || $location === '') {
        $uploadError = "Please fill all fields before matching.";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $targetDir = "uploads/temp_matches/";

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $fileName = time() . "_" . basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $fileName;
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($imageFileType, $allowed)) {
                $uploadError = "Only JPG, JPEG, PNG, and WEBP files are allowed.";
            } else {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $uploadedImage = $targetFile;
                } else {
                    $uploadError = "Image upload failed.";
                }
            }
        } else {
            $uploadError = "Please upload an item image.";
        }

        if ($uploadError === "") {
            $uploadedItem = [
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'location' => $location,
                'image' => $uploadedImage,
                'type' => 'lost'
            ];

            $foundItems = mysqli_query($conn, "SELECT * FROM items1 WHERE type='found' ORDER BY id DESC");

            while ($row = mysqli_fetch_assoc($foundItems)) {
                $score = 0;
                $reasons = [];

                $inputCategory = strtolower(trim($uploadedItem['category'] ?? ''));
                $rowCategory = strtolower(trim($row['category'] ?? ''));

                $inputLocation = strtolower(trim($uploadedItem['location'] ?? ''));
                $rowLocation = strtolower(trim($row['location'] ?? ''));

                $inputName = strtolower(trim($uploadedItem['name'] ?? ''));
                $rowName = strtolower(trim($row['name'] ?? ''));

                $inputDesc = strtolower(trim($uploadedItem['description'] ?? ''));
                $rowDesc = strtolower(trim($row['description'] ?? ''));

                if ($inputCategory !== '' && $inputCategory === $rowCategory) {
                    $score += 35;
                    $reasons[] = "Same category";
                }

                if ($inputLocation !== '' && $inputLocation === $rowLocation) {
                    $score += 25;
                    $reasons[] = "Same location";
                }

                similar_text($inputName, $rowName, $namePercent);
                $nameScore = round($namePercent * 0.25);
                $score += $nameScore;
                if ($nameScore > 8) {
                    $reasons[] = "Similar item name";
                }

                similar_text($inputDesc, $rowDesc, $descPercent);
                $descScore = round($descPercent * 0.15);
                $score += $descScore;
                if ($descScore > 5) {
                    $reasons[] = "Description keywords matched";
                }

                if (!empty($row['image'])) {
                    $score += 5;
                    $reasons[] = "Image available";
                }

                if ($score > 100) $score = 100;

                $row['match_score'] = $score;
                $row['reasons'] = $reasons;
                $matches[] = $row;
            }

            usort($matches, function ($a, $b) {
                return $b['match_score'] <=> $a['match_score'];
            });

            $matches = array_filter($matches, function ($item) {
                return $item['match_score'] >= 20;
            });

            $matches = array_values($matches);
            $totalMatches = count($matches);
            $topScore = $totalMatches > 0 ? $matches[0]['match_score'] : 0;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Matching</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background:
                radial-gradient(circle at 20% 20%, rgba(168, 85, 247, 0.14), transparent 24%),
                radial-gradient(circle at 80% 30%, rgba(59, 130, 246, 0.12), transparent 20%),
                linear-gradient(135deg, #050816 0%, #0b1020 45%, #111827 100%);
            color: white;
            overflow-x: hidden;
            min-height: 100vh;
        }

        #bgCanvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .page {
            width: min(1200px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 60px;
            position: relative;
            z-index: 1;
        }

        .hero {
            margin-bottom: 28px;
            padding: 24px 0;
        }

        .hero h1 {
            font-size: clamp(28px, 4vw, 44px);
            margin-bottom: 10px;
        }

        .hero p {
            color: rgba(255, 255, 255, 0.72);
            font-size: 16px;
            max-width: 700px;
            line-height: 1.7;
        }

        .upload-box,
        .summary-card,
        .feature-card,
        .lost-card,
        .match-card,
        .empty {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            backdrop-filter: blur(14px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        }

        .upload-box {
            padding: 22px;
            margin-bottom: 24px;
        }

        .upload-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .upload-grid .full {
            grid-column: 1 / -1;
        }

        .input,
        .textarea,
        .file-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.06);
            color: white;
            outline: none;
        }

        .textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #3b82f6);
            color: white;
        }

        .error-box {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.18);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-card {
            padding: 18px;
        }

        .summary-label {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 8px;
        }

        .summary-value {
            font-size: 28px;
            font-weight: 700;
        }

        .summary-sub {
            margin-top: 8px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.75);
        }

        .section-title {
            font-size: 22px;
            margin: 32px 0 16px;
        }

        .feature-card {
            padding: 22px;
            margin-bottom: 24px;
        }

        .lost-card {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 20px;
            padding: 18px;
        }

        .lost-card img,
        .match-card img {
            width: 100%;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.04);
        }

        .lost-card img {
            height: 220px;
            padding: 12px;
            border-radius: 18px;
        }

        .lost-info h3 {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .lost-info p {
            margin: 8px 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.6;
        }

        .pill-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(168, 85, 247, 0.14);
            border: 1px solid rgba(168, 85, 247, 0.20);
            color: #e9d5ff;
            font-size: 13px;
        }

        .matches-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            margin-top: 18px;
        }

        .match-card {
            padding: 16px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .match-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.24);
        }

        .match-card img {
            height: 170px;
            border-radius: 14px;
            padding: 10px;
            margin-bottom: 14px;
        }

        .match-card h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .match-card p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            font-size: 14px;
        }

        .score {
            display: inline-block;
            margin: 12px 0;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            background: rgba(147, 51, 234, 0.18);
            color: #d8b4fe;
            border: 1px solid rgba(147, 51, 234, 0.24);
        }

        .reasons {
            margin: 12px 0 0;
            padding-left: 18px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
        }

        .reasons li {
            margin-bottom: 6px;
        }

        .match-actions {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .empty {
            text-align: center;
            padding: 42px 20px;
            color: rgba(255, 255, 255, 0.76);
        }

        @media (max-width: 768px) {
            .upload-grid {
                grid-template-columns: 1fr;
            }

            .lost-card {
                grid-template-columns: 1fr;
            }

            .lost-card img {
                height: 200px;
            }

            .matches-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <canvas id="bgCanvas"></canvas>

    <div class="page">
        <div class="hero">
            <h1>AI Matching</h1>
            <p>Upload your lost item image and details to get suggested found-item matches.</p>
        </div>

        <form class="upload-box" method="POST" enctype="multipart/form-data">
            <div class="upload-grid">
                <input type="text" name="name" class="input" placeholder="Item name" required>
                <input type="text" name="category" class="input" placeholder="Category" required>
                <input type="text" name="location" class="input" placeholder="Lost location" required>
                <input type="file" name="image" class="file-input" accept="image/*" required>
                <textarea name="description" class="textarea full" placeholder="Describe your item" required></textarea>
                <div class="full">
                    <button type="submit" name="find_match" class="btn btn-primary">Find Similar Items</button>
                </div>
            </div>

            <?php if ($uploadError !== "") { ?>
                <div class="error-box"><?php echo esc($uploadError); ?></div>
            <?php } ?>
        </form>

        <?php if ($uploadedItem) { ?>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">Uploaded Item</div>
                    <div class="summary-value">1</div>
                    <div class="summary-sub">Current image search request</div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Suggested Matches</div>
                    <div class="summary-value"><?php echo $totalMatches; ?></div>
                    <div class="summary-sub">Found items ranked by relevance</div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Top Match Score</div>
                    <div class="summary-value"><?php echo $topScore; ?>%</div>
                    <div class="summary-sub">Highest confidence result</div>
                </div>
            </div>

            <h2 class="section-title">Uploaded Lost Item</h2>
            <div class="lost-card">
                <img src="<?php echo esc($uploadedItem['image']); ?>" alt="Uploaded item">
                <div class="lost-info">
                    <h3><?php echo esc($uploadedItem['name']); ?></h3>
                    <p><?php echo esc($uploadedItem['description']); ?></p>
                    <div class="pill-row">
                        <span class="pill">📦 <?php echo esc($uploadedItem['category']); ?></span>
                        <span class="pill">📍 <?php echo esc($uploadedItem['location']); ?></span>
                        <span class="pill">🏷 <?php echo esc($uploadedItem['type']); ?></span>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Suggested Matches</h2>

            <?php if (count($matches) > 0) { ?>
                <div class="matches-grid">
                    <?php foreach (array_slice($matches, 0, 6) as $match) { ?>
                        <div class="match-card">
                            <img src="uploads/items/<?php echo esc($match['image']); ?>" alt="Matched item">
                            <h3><?php echo esc($match['name']); ?></h3>
                            <p><?php echo esc($match['description']); ?></p>
                            <div class="score"><?php echo (int)$match['match_score']; ?>% Match</div>
                            <p>📍 <?php echo esc($match['location']); ?></p>
                            <p>📦 <?php echo esc($match['category']); ?></p>

                            <?php if (!empty($match['reasons'])) { ?>
                                <ul class="reasons">
                                    <?php foreach ($match['reasons'] as $reason) { ?>
                                        <li><?php echo esc($reason); ?></li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>

                            <div class="match-actions">
                                <a href="view_item.php?id=<?php echo (int)$match['id']; ?>" class="btn btn-primary">View Details</a>
                                <a href="chat.php" class="btn btn-secondary">Start Chat</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php
            } else { ?>
                <div class="empty">No similar suggested matches found for this uploaded item.</div>
            <?php } ?>
        <?php } ?>
    </div>

    <script>
        const canvas = document.getElementById("bgCanvas");
        const ctx = canvas.getContext("2d");

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();

        let points = [];
        const count = window.innerWidth < 768 ? 45 : 80;

        for (let i = 0; i < count; i++) {
            points.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                dx: (Math.random() - 0.5) * 0.45,
                dy: (Math.random() - 0.5) * 0.45
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            points.forEach((p, i) => {
                p.x += p.dx;
                p.y += p.dy;

                if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.dy *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, 2, 0, Math.PI * 2);
                ctx.fillStyle = "rgba(168,85,247,0.75)";
                ctx.fill();

                for (let j = i + 1; j < points.length; j++) {
                    const dx = p.x - points[j].x;
                    const dy = p.y - points[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(points[j].x, points[j].y);
                        ctx.strokeStyle = "rgba(168,85,247,0.12)";
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(animate);
        }
        animate();

        window.addEventListener("resize", () => {
            resize();
            points = [];
            const newCount = window.ierWidth < 768 ? 45 : 80;
            for (let i = 0; i < newCount; i++) {
                points.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    dx: (Math.random() - 0.5) * 0.45,
                    dy: (Math.random() - 0.5) * 0.45
                });
            }
        });
    </script>
</body>

</html>