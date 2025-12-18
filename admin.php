<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

//handle selected movie
$selected_movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 1;

$movies_result = $conn->query("SELECT * FROM movies ORDER BY title ASC");

$critics_stmt = $conn->prepare("SELECT * FROM top_critic_reviews WHERE movie_id = ? ORDER BY created_at DESC");
$critics_stmt->bind_param("i", $selected_movie_id);
$critics_stmt->execute();
$critics_result = $critics_stmt->get_result();

$audience_stmt = $conn->prepare("SELECT * FROM audience_reviews WHERE movie_id = ? ORDER BY created_at DESC");
$audience_stmt->bind_param("i", $selected_movie_id);
$audience_stmt->execute();
$audience_result = $audience_stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <meta name="description"
        content="Discover the best Filipino movies through in-depth reviews, recommendations, and critiques. Celebrate Philippine cinema and explore its cultural and social significance with PHILikula." />
    <meta name="keywords"
        content="Filipino movies, Philippine cinema, movie reviews, PHILikula, Pinoy films, Filipino film recommendations, movie critiques, Philippine culture, classic Filipino movies, contemporary Filipino cinema" />
    <meta name="audience" content="Filipino movie enthusiasts, film critics, and students of Philippine cinema" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:wght@400;500;700&family=Zen+Tokyo+Zoo&display=swap"
        rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inclusive+Sans:ital@0;1&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:wght@400;500;700&family=Zen+Tokyo+Zoo&display=swap"
        rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inclusive+Sans&family=Inknut+Antiqua:wght@300;400;500;600;700;800;900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:wght@400;500;700&family=Zen+Tokyo+Zoo&display=swap"
        rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inclusive+Sans&family=Inknut+Antiqua:wght@300;400;500;600;700;800;900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:wght@400;500;700&family=Zen+Tokyo+Zoo&display=swap"
        rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <title>PHILiKula - Movie Review</title>
    <link rel="stylesheet" href="other-style.css" />
    <link rel="stylesheet" href="header-style.css" />
    <link rel="stylesheet" href="footer.css" />
    <link rel="stylesheet" href="responsive.css" />
    <link rel="stylesheet" href="animation.css" />
    <link rel="stylesheet" href="perMoviecopy.css" />
    <link rel="stylesheet" href="PHILhome.css" />

    <link rel="stylesheet" href="admin.css" />

    <link rel="stylesheet" href="movie-search.css">
    <script defer src="movie-search.js"></script>

    <style>
        .head-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 45px;
            margin-left: 140px;
        }

        .modal-content {
            width: 40%;
            height: auto;
        }

        .addName {
            font-size: small;
            padding: 2% 5%;
        }

        .logo {
            margin-left: 0px;
        }

        h1 {
            font-size: 2rem;
        }

        .h3edit {
            font-size: 1.2rem;
        }

        .select-movie {
            width: 300px;
            padding: 8px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .logo-container {
            margin-top: 15px;
        }


        .reviews-table td {
            color: #333
        }

        .table-wrapper {
            height: 550px;
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 768px) {
            .logout-btn {
                float: inline-end;
                margin-top: 5%;
                border-radius: 25px;
                font-size: 1rem;
                padding: 2% 5%;
                width: auto;
            }

            .container {
                margin: 10px;
                width: 95%;
            }

            h1 {
                font-size: 2rem;
                margin-bottom: 10%;

            }

            h3 {
                font-size: 1.2rem;
            }

            .select-movie {
                font-size: 1rem;
            }

            .option-movie {
                font-size: 10px;

            }

            .top-title {
                margin-top: 40px;
            }

            .logo-container {
                margin-top: -70px;
            }

            .logo-icon {
                margin-top: 40px;
            }

            .head-container {
                height: 130px;
            }

            .head-bottom {
                margin-top: 0px;
                margin-left: 70px;
            }

            .head-top {
                margin-top: 5%;
            }

            .tablink {
                width: 40%;
                padding: 10px 20px;
                align-items: center;
            }

            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }


            .modal-content {
                width: 80%;
                height: auto;
                margin: 40% auto;
            }
        }
    </style>

</head>

<body>
    <!-- main from ivan starts here-->
    <div class="main-container">
        <div class="head-container">
            <div class="head-top">
                <div class="logo-container" title="PHILIKULA">
                    <div class="logo">
                        <span class="ph">PH</span><span class="il">IL</span><span class="ikula">iKula</span>

                        <div class="hamburger" onclick="toggleMenu()" title="MENUS"></div>
                    </div>

                    <div class="logo-pic">
                        <img src="PHILIKULAPHOTOS/logo.png" alt="Logo" class="logo-icon" />
                    </div>
                </div>

                <div class="head-right" id="pasaway">
                    <div class="head-bottom">
                        <div class="top-title">MOVIE REVIEWS</div>

                        <div class="top-title-info">Your Guide to Filipino Movies</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ivan head ends here -->




        <div class="first-container">
            <div class="container">
                <h1>Admin Dashboard - Manage Reviews</h1>
                <a href="logout.php" class="logout-btn">LOG OUT</a>

                <div class="movie-select">
                    <form method="GET" action="">
                        <!-- <label for="movie_id">Select Movie:</label> -->
                        <select class="select-movie" name="movie_id" id="movie_id" onchange="this.form.submit()">
                            <?php while ($movie = $movies_result->fetch_assoc()): ?>
                                <option class="option-movie" value="<?= $movie['movie_id'] ?>"
                                    <?= $selected_movie_id == $movie['movie_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($movie['title']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </form>
                </div>


                <div class="tabs">
                    <button class="tablink active" onclick="openTab(event,'critics')">Top Critic Reviews</button>
                    <button class="tablink" onclick="openTab(event,'audience')">Audience Reviews</button>
                </div>

                <!-- Top Critic Tab -->
                <div id="critics" class="tabcontent" style="display:block;">
                    <!-- <h2>Top Critic Reviews</h2> -->


                    <h3>Add New Critic Review</h3>
                    <form method="POST" action="process_review.php">
                        <input type="hidden" name="type" value="critic">
                        <input type="hidden" name="movie_id" value="<?= $selected_movie_id ?>">
                        <div class="inputNew">
                            <input type="text" name="critic_name" placeholder="Critic Name" required>
                            <input type="text" name="editorial_company" placeholder="Editorial Company">
                        </div>
                        <textarea name="review_text" placeholder="Review Text" required></textarea>
                        <input type="url" name="review_link" placeholder="Review Link">
                        <button type="submit" name="action" value="add">Add Review</button>
                    </form>

<br>
                <h2>Critic Reviews</h2>
                    <div class="table-wrapper">
                        <table class="reviews-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Review Text</th>
                                    <th>Link</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($critics_result->num_rows > 0): ?>
                                    <?php while ($row = $critics_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['critic_name']) ?></td>
                                            <td><?= htmlspecialchars($row['editorial_company']) ?></td>
                                            <td class="review-text"><?= htmlspecialchars($row['review_text']) ?></td>
                                            <td>
                                                <a href="<?= htmlspecialchars($row['review_link']) ?>" target="_blank"
                                                    class="link-btn">Visit</a>
                                            </td>
                                            <td class="actions-cell">

                                                <button class="btn-edit" onclick="openCriticEdit(this)"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-name="<?= htmlspecialchars($row['critic_name'], ENT_QUOTES) ?>"
                                                    data-company="<?= htmlspecialchars($row['editorial_company'], ENT_QUOTES) ?>"
                                                    data-text="<?= htmlspecialchars($row['review_text'], ENT_QUOTES) ?>"
                                                    data-link="<?= htmlspecialchars($row['review_link'], ENT_QUOTES) ?>">
                                                    Edit
                                                </button>



                                                <button class="btn-delete"
                                                    onclick="if(confirm('Delete this review?')) { window.location='process_review.php?action=delete&type=critic&id=<?= $row['id'] ?>&movie_id=<?= $selected_movie_id ?>'; }">
                                                    Delete
                                                </button>

                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:20px; font-style:italic;">
                                            No reviews found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>



                    <!-- Critic Edit Modal -->
                    <div id="criticEditModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('criticEditModal')">&times;</span>
                            <h3 class="h3edit">Edit Critic Review</h3>
                            <form method="POST" action="process_review.php">
                                <input type="hidden" name="type" value="critic">
                                <input type="hidden" name="id" id="critic_edit_id">
                                <input type="hidden" name="movie_id" value="<?= $selected_movie_id ?>">
                                <div class="">
                                    <input type="text" name="critic_name" class="addName" id="critic_edit_name"
                                        placeholder="Critic Name" required>
                                    <input type="text" name="editorial_company" id="critic_edit_company"
                                        placeholder="Editorial Company">
                                </div>
                                <textarea name="review_text" id="critic_edit_text" placeholder="Review Text"
                                    required></textarea>
                                <input type="url" name="review_link" id="critic_edit_link" placeholder="Review Link">
                                <button type="submit" name="action" value="edit">Save Changes</button>
                            </form>
                        </div>
                    </div>


                    <br>

                </div>

                <!-- Audience Tab -->
                <div id="audience" class="tabcontent">
                    <!-- <h2>Audience Reviews</h2> -->




                    <h3>Add New Audience Review</h3>
                    <form method="POST" action="process_review.php">
                        <input type="hidden" name="type" value="audience">
                        <input type="hidden" name="movie_id" value="<?= $selected_movie_id ?>">
                        <div class="inputNew">
                            <input type="text" name="audience_name" placeholder="Audience Name" required>
                            <select name="rating" required>
                                <option class="option-movie" value="">Rating</option>
                                <option class="option-movie" value="1">1 Star</option>
                                <option class="option-movie" value="2">2 Stars</option>
                                <option class="option-movie" value="3">3 Stars</option>
                                <option class="option-movie" value="4">4 Stars</option>
                                <option class="option-movie" value="5">5 Stars</option>
                            </select>
                        </div>
                        <textarea name="review_text" placeholder="Review Text" required></textarea>
                        <button type="submit" name="action" value="add">Add Review</button>
                    </form>

                                    <br>
                  <h2>Audience Reviews</h2>

                    <div class="table-wrapper">
                        <table class="reviews-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Rating</th>
                                    <th>Review Text</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($audience_result->num_rows > 0): ?>
                                    <?php while ($row = $audience_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['audience_name']) ?></td>
                                            <td><?= htmlspecialchars($row['rating']) ?></td>
                                            <td class="review-text"><?= htmlspecialchars($row['review_text']) ?></td>
                                            <td class="actions-cell" id="action-cellAud">
                                                <button class="btn-edit" onclick="openAudienceEdit(this)"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-name="<?= htmlspecialchars($row['audience_name'], ENT_QUOTES) ?>"
                                                    data-rating="<?= $row['rating'] ?>"
                                                    data-text="<?= htmlspecialchars($row['review_text'], ENT_QUOTES) ?>">
                                                    Edit
                                                </button>
                                                <button class="btn-delete"
                                                    onclick="if(confirm('Delete this review?')) { window.location='process_review.php?action=delete&type=audience&id=<?= $row['id'] ?>&movie_id=<?= $selected_movie_id ?>'; }">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:20px; font-style:italic;">
                                            No reviews found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Audience Edit Modal -->
                    <div id="audienceEditModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('audienceEditModal')">&times;</span>
                            <h3>Edit Audience Review</h3>
                            <form method="POST" action="process_review.php">
                                <input type="hidden" name="type" value="audience">
                                <input type="hidden" name="id" id="audience_edit_id">
                                <input type="hidden" name="movie_id" value="<?= $selected_movie_id ?>">
                                <input type="text" name="audience_name" id="audience_edit_name"
                                    placeholder="Audience Name" required>
                                <select name="rating" id="audience_edit_rating" required>
                                    <option class="option-movie" value="1">1 Star</option>
                                    <option class="option-movie" value="2">2 Stars</option>
                                    <option class="option-movie" value="3">3 Stars</option>
                                    <option class="option-movie" value="4">4 Stars</option>
                                    <option class="option-movie" value="5">5 Stars</option>
                                </select>
                                <textarea name="review_text" id="audience_edit_text" placeholder="Review Text"
                                    required></textarea>
                                <button type="submit" name="action" value="edit">Save Changes</button>
                            </form>
                        </div>
                    </div>


                    <br>

                </div>
            </div>
        </div>




    </div>
    <script src="script.js"></script>
    <script src="burger.js"></script>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablink");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }


        function openCriticEdit(btn) {
            document.getElementById('critic_edit_id').value = btn.dataset.id;
            document.getElementById('critic_edit_name').value = btn.dataset.name;
            document.getElementById('critic_edit_company').value = btn.dataset.company;
            document.getElementById('critic_edit_text').value = btn.dataset.text;
            document.getElementById('critic_edit_link').value = btn.dataset.link;

            var modal = document.getElementById('criticEditModal');
            modal.style.display = 'block';
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function openAudienceEdit(btn) {
            document.getElementById('audience_edit_id').value = btn.dataset.id;
            document.getElementById('audience_edit_name').value = btn.dataset.name;
            document.getElementById('audience_edit_rating').value = btn.dataset.rating;
            document.getElementById('audience_edit_text').value = btn.dataset.text;

            var modal = document.getElementById('audienceEditModal');
            modal.style.display = 'block';
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });




    </script>


</body>

</html>