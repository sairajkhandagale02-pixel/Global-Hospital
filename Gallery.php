<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Global Hospital</title>
    <link rel="icon" href="img/img4.jpg" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .gallery-card {
            overflow: hidden;
            border: 0;
            height: 100%;
            box-shadow: 0 5px 18px rgba(13, 109, 253, .10);
        }

        .gallery-card img,
        .gallery-video {
            width: 100%;
            height: 225px;
            object-fit: cover;
        }

        .gallery-card img {
            transition: transform .4s ease;
        }

        .gallery-card:hover img {
            transform: scale(1.05);
        }

        .media-wrap {
            position: relative;
            overflow: hidden;
        }

        .video-label {
            position: absolute;
            top: 14px;
            left: 14px;
            background: #0d6efd;
            color: #fff;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 13px;
        }

        .play-button {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            color: white;
            font-size: 52px;
            text-shadow: 0 2px 8px #000;
            pointer-events: none;
        }

        .gallery-card .card-body {
            padding: 22px;
        }

        .gallery-card h5 {
            color: #123a70;
        }
    </style>
</head>

<body>
    <?php include_once('header.php'); ?>

    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Our Gallery</h1>
            <p class="lead">A glimpse inside Global Hospital</p>
        </div>
    </section>
    <?php 
    $sql = "SELECT DISTINCT category FROM tblgallery WHERE status = 'Active' ORDER BY category ASC";
    $result = mysqli_query($conn, $sql);
    
    ?>
    <main class="container my-5">
        <div class="text-center mb-4">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <button class="btn btn-primary filter-btn me-1 mb-2" data-filter="all">All</button>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <button class="btn btn-outline-primary filter-btn me-1 mb-2" data-filter="<?php echo htmlspecialchars(strtolower($row['category']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?></button>
                <?php } ?>
                <?php } ?>
        </div>
        <div class="row g-4">
            <?php 
            $sql = "SELECT * FROM tblgallery WHERE status = 'Active' ORDER BY category ASC, insert_time DESC";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) { 
                $category = strtolower($row['category']);
                $imagePath = str_replace('../', '', $row['image']);

                $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
                $description = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
                $mediaType = htmlspecialchars($row['media_type'], ENT_QUOTES, 'UTF-8');
            ?>
            <div class="col-md-6 col-lg-4">
                <article class="card gallery-card" data-category="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="media-wrap"><img
                            src="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo $title; ?>"><span class="video-label"><?php echo $mediaType; ?></span></div>
                    <div class="card-body">
                        <h5><?php echo $title; ?></h5>
                        <p class="text-muted mb-0"><?php echo $description; ?>
                        </p>
                    </div>
                </article>
            </div>
            <?php } ?>
             
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        document.querySelectorAll('.filter-btn').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(item => item.classList.replace('btn-primary', 'btn-outline-primary'));
            button.classList.replace('btn-outline-primary', 'btn-primary');
            const filter = button.dataset.filter;
            document.querySelectorAll('.gallery-card').forEach(card => {
                card.closest('[class*="col-"]').style.display = filter === 'all' || card.dataset.category === filter ? '' : 'none';
            });
        }));
    </script>
    <?php include_once('footer.php'); ?>
