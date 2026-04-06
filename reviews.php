<?php
// Include your database connection
include("db_connection.php");

// Fetch reviews from the database
$sql = "SELECT name, review, rating, submitted_at FROM reviews ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <!-- Font Awesome for star icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset and base styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f0f4f8;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #334e68;
        }
        .reviews-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .review-card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .review-card:hover {
            transform: scale(1.02);
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .review-header h4 {
            margin: 0;
            font-size: 1.2rem;
            color: #276749;
        }
        .review-date {
            font-size: 0.9rem;
            color: #718096;
        }
        .review-text {
            font-size: 1rem;
            line-height: 1.5;
            color: #2d3748;
            margin-bottom: 10px;
        }
        .review-rating {
            color: #f6ad55;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .review-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <h1>Customer Reviews</h1>
    <div class="reviews-wrapper">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $name = htmlspecialchars($row["name"]);
                $review = nl2br(htmlspecialchars($row["review"]));
                $rating = (int)$row["rating"];
                $submitted_at = date("F j, Y", strtotime($row["submitted_at"]));

                // Generate star rating using Font Awesome icons
                $stars = str_repeat('<i class="fas fa-star"></i>', $rating) . str_repeat('<i class="far fa-star"></i>', 5 - $rating);

                echo "<div class='review-card'>";
                echo "<div class='review-header'>";
                echo "<h4>$name</h4>";
                echo "<span class='review-date'>$submitted_at</span>";
                echo "</div>";
                echo "<p class='review-text'>$review</p>";
                echo "<div class='review-rating'>$stars</div>";
                echo "</div>";
            }
        } else {
            echo "<p>No reviews yet.</p>";
        }
        ?>
    </div>
</body>
</html>
