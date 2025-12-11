<?php
require_once "../includes/auth.php";
require_once "../includes/config.php";

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// --- About ---
if(isset($_POST['add_about'])){
    $content = $conn->real_escape_string($_POST['new_content']);
    $image_path = "";

    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $filename;

        if(move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)){
            $image_path = $filename;
        }
    }

    $conn->query("INSERT INTO about (content, image, is_active) VALUES ('$content', '$image_path', 1)");
    $msg_about = "New About section added!";
}

if(isset($_POST['save_about'])){
    $id = (int)$_POST['about_id'];
    $content = $conn->real_escape_string($_POST['content']);
    $image_sql = "";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_sql = ", image='$filename'";
        }
    }

    $conn->query("UPDATE about SET content='$content' $image_sql WHERE id=$id");
    $msg_about = "About section updated!";
}

if(isset($_POST['delete_about'])){
    $id = (int)$_POST['delete_about'];
    $conn->query("DELETE FROM about WHERE id=$id");
    $msg_about = "About section deleted!";
}



// --- Technical Skills ---
if(isset($_POST['save_skill'])){
    $skill_id = $_POST['skill_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    
    $image_sql = "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_sql = ", image_url='$filename'";
        }
    }

    $conn->query("UPDATE skills SET name='$name', category='$category' $image_sql WHERE id=$skill_id");
    $msg_skill = "Skill updated successfully!";
}
if(isset($_POST['add_skill'])){
    $name = $conn->real_escape_string($_POST['new_name']);
    $category = $conn->real_escape_string($_POST['new_category']);
    $image_path = '';

    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)){
            $image_path = $filename;
        }
    }

    $conn->query("INSERT INTO skills (name, category, image_url, is_active) VALUES ('$name','$category','$image_path',1)");
    $msg_skill = "New skill added!";
}
if(isset($_POST['delete_skill'])){
    $id = (int)$_POST['delete_skill'];
    $conn->query("DELETE FROM skills WHERE id=$id");
    $msg_skill = "Skill deleted!";
}
// --- Add Project ---
if(isset($_POST['add_project'])){
    $title = $conn->real_escape_string($_POST['new_title']);
    $description = $conn->real_escape_string($_POST['new_description']);
    $tags = isset($_POST['tags']) ? implode(',', $_POST['tags']) : '';
    $tags = $conn->real_escape_string($tags);
    $link = $conn->real_escape_string($_POST['new_link']);
    $image_path = '';

    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)){
            $image_path = $filename;
        }
    }

    $conn->query("INSERT INTO projects (title, description, tags, link, image_url, is_active) VALUES ('$title','$description','$tags','$link','$image_path',1)");
    $msg_project = "New project added!";
}
// --- Save Project ---
if(isset($_POST['save_project'])){
    $project_id = $_POST['project_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $tags = isset($_POST['tags']) ? implode(',', $_POST['tags']) : '';
    $tags = $conn->real_escape_string($tags);
    $link = $conn->real_escape_string($_POST['link']);

    $image_sql = "";
    if(isset($_FILES['new_image']) && $_FILES['new_image']['name'] != ""){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)){
            $image_sql = ", image_url='$filename'";
        }
    }

    $conn->query("UPDATE projects SET title='$title', description='$description', tags='$tags', link='$link' $image_sql WHERE id=$project_id");
    $msg_project = "Project updated!";
}
// --- Delete Project ---
if(isset($_POST['delete_project'])){
    $id = (int)$_POST['delete_project'];
    $conn->query("DELETE FROM projects WHERE id=$id");
    $msg_project = "Project deleted!";
}

// --- Education ---
if(isset($_POST['save_edu'])){
    $edu_id = $_POST['edu_id'];
    $degree = $conn->real_escape_string($_POST['degree']);
    $institution = $conn->real_escape_string($_POST['institution']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $description = $conn->real_escape_string($_POST['description']);
    $is_certification = $conn->real_escape_string($_POST['is_certification']);
    
    $image_sql = "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_sql = ", image_url='$filename'";
        }
    }
    $conn->query("UPDATE education SET degree='$degree', institution='$institution', start_date='$start_date', end_date='$end_date', description='$description', is_certification='$is_certification' $image_sql WHERE id=$edu_id");
    $msg_edu = "Education updated!";
}
if(isset($_POST['add_edu'])){
    $degree = $conn->real_escape_string($_POST['new_degree']);
    $institution = $conn->real_escape_string($_POST['new_institution']);
    $start_date = $_POST['new_start_date'];
    $end_date = $_POST['new_end_date'];
    $description = $conn->real_escape_string($_POST['new_description']);
    $is_certification = $conn->real_escape_string($_POST['new_is_certification']);
    $image_path = '';

    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $filename;
        if(move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)){
            $image_path = $filename;
        }
    }

    $conn->query("INSERT INTO education (degree,institution,start_date,end_date,description,is_certification,image_url,is_active) VALUES ('$degree','$institution','$start_date','$end_date','$description','$is_certification','$image_path',1)");
    $msg_edu = "New education added!";
}
if(isset($_POST['delete_edu'])){
    $id = (int)$_POST['delete_edu'];
    $conn->query("DELETE FROM education WHERE id=$id");
    $msg_edu = "Education deleted!";
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Admin Dashboard | Martinez</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="../assets/css/main.css" />
    <noscript><link rel="stylesheet" href="../assets/css/noscript.css" /></noscript>
    <style>
        .button { padding: 0.5em 1em; margin-top: 0.5em; display: inline-block; }
        .editable-input { width: 100%; padding: 0.5em; margin-bottom: 0.5em; }
        textarea.editable-input { height: 80px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1em; }
        th, td { border: 1px solid #ddd; padding: 0.5em; text-align: left; }
        th { background: #f4f4f4; }
        article { margin-bottom: 2rem; }
        .skill-category-card, .project-card, .education-card { border:1px solid #ddd; padding:10px; margin-bottom:10px; }
    </style>
</head>
<body class="is-preload">
<div id="wrapper">

    <header id="header">
        <div class="content">
            <div class="inner">
                <h1>Admin Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#technical">Technical Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div id="main">

        <!-- About Section -->
        <article id="about">
            <h2 class="major">About Section</h2>
            <?php
            $about = $conn->query("SELECT * FROM about WHERE is_active=1 ORDER BY display_order LIMIT 1");
            if($about->num_rows > 0):
                $row = $about->fetch_assoc();
            ?>
            <?php if(isset($msg_about)) echo "<p style='color:green;'>$msg_about</p>"; ?>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $row['id']; ?>">

                <label><strong>About Content:</strong></label><br>
                <textarea name="content" class="editable-input" style="height:150px;"><?php echo htmlspecialchars($row['content']); ?></textarea><br>

                <?php if(!empty($row['image'])): ?>
                    <img src="../uploads/<?php echo $row['image']; ?>" style="max-width:200px; margin-bottom:10px;"><br>
                <?php endif; ?>

                <label><strong>Update Image:</strong></label><br>
                <input type="file" name="image"><br><br>

                <button type="submit" name="save_about" class="button primary">Save</button>
            </form>

            <hr>

            <!-- Delete About Section -->
            <form method="post">
                <button type="submit" name="delete_about" value="<?php echo $row['id']; ?>" class="button danger">
                    Delete About Section
                </button>
            </form>

            <?php else: ?>
                <p>No About section found.</p>

                <!-- CREATE NEW ABOUT SECTION -->
                <h4>Add New About Section</h4>
                <form method="post" enctype="multipart/form-data">
                    <textarea name="new_content" class="editable-input" style="height:150px;" placeholder="Write something about yourself..."></textarea>
                    <label><strong>Upload Image:</strong></label><br>
                    <input type="file" name="new_image"><br><br>
                    <button type="submit" name="add_about" class="button primary">Add About Section</button>
                </form>
            <?php endif; ?>
        </article>


        <!-- Technical Skills -->
        <article id="technical">
            <h2 class="major">Technical Skills</h2>
            <?php if(isset($msg_skill)) echo "<p style='color:green;'>$msg_skill</p>"; ?>
            <?php
            $categories = ['Frontend Development','Backend Development','Tools'];
            foreach($categories as $cat):
                echo "<div class='skill-category-card'><h3>$cat</h3><ul>";
                $skills = $conn->query("SELECT * FROM skills WHERE category='$cat' AND is_active=1 ORDER BY display_order");
                while($s = $skills->fetch_assoc()):
            ?>
                <li>
                    <form method="post" enctype="multipart/form-data" style="display:inline-block;">
                        <input type="hidden" name="skill_id" value="<?php echo $s['id']; ?>">
                        <div class="skill-form-row">
                            <input type="text" name="name" 
                                value="<?php echo htmlspecialchars($s['name']); ?>" 
                                placeholder="Skill Name">

                            <input type="text" name="category" 
                                value="<?php echo htmlspecialchars($s['category']); ?>" 
                                placeholder="Category">
                        </div>
                        <?php if(!empty($s['image_url'])): ?>
                            <img src="../uploads/<?php echo $s['image_url']; ?>" style="max-width:100px;"><br>
                        <?php endif; ?>
                        <label>Update Image:</label>
                        <input type="file" name="image"><br>
                        <button type="submit" name="save_skill" class="button primary">Save</button>
                        <button type="submit" name="delete_skill" value="<?php echo $s['id']; ?>" class="button danger">Delete</button>
                    </form>
                </li>
            <?php
                endwhile;
                echo "</ul></div>";
            endforeach;
            ?>
            <h4>Add New Skill</h4>
            <form method="post" enctype="multipart/form-data">
                <input type="text" name="new_name" class="editable-input" placeholder="Skill Name" required>
                <input type="text" name="new_category" class="editable-input" placeholder="Category" required>
                <input type="file" name="new_image"><br>
                <button type="submit" name="add_skill" class="button primary">Add Skill</button>
            </form>
        </article>

       <!-- Projects -->
        <article id="projects">
            <h2 class="major">Projects</h2>
            <?php if(isset($msg_project)) echo "<p style='color:green;'>$msg_project</p>"; ?>

            <?php
            $projects = $conn->query("SELECT * FROM projects WHERE is_active=1 ORDER BY display_order");
            $predefined_tags = ['PHP','JavaScript','HTML','CSS','Python','Java','C++','React','Node.js'];
            
            while($p = $projects->fetch_assoc()):
                $selected_tags = !empty($p['tags']) ? explode(',', $p['tags']) : [];
            ?>
                <div class="project-card">
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="project_id" value="<?php echo $p['id']; ?>">

                        <input type="text" name="title" value="<?php echo htmlspecialchars($p['title']); ?>" class="editable-input" placeholder="Title">
                        <textarea name="description" class="editable-input" placeholder="Description"><?php echo htmlspecialchars($p['description']); ?></textarea>

                        <!-- Tags as Circle Buttons -->
                        <label><strong>Tags:</strong></label><br>
                        <div class="tag-buttons">
                            <?php foreach($predefined_tags as $tag):
                                $active = in_array($tag, $selected_tags) ? 'active' : '';
                            ?>
                                <span class="tag-btn <?php echo $active; ?>" data-tag="<?php echo $tag; ?>">
                                    <?php echo $tag; ?>
                                    <input type="checkbox" name="tags[]" value="<?php echo $tag; ?>" <?php echo $active ? 'checked' : ''; ?> hidden>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <br>

                        <input type="text" name="link" value="<?php echo htmlspecialchars($p['link']); ?>" class="editable-input" placeholder="Link"><br>

                        <?php if(!empty($p['image_url'])): ?>
                            <img src="../uploads/<?php echo $p['image_url']; ?>" style="max-width:200px;"><br>
                        <?php endif; ?>

                        <label>Update Image:</label>
                        <input type="file" name="new_image"><br>

                        <button type="submit" name="save_project" class="button primary">Save</button>
                        <button type="submit" name="delete_project" value="<?php echo $p['id']; ?>" class="button danger">Delete</button>
                    </form>
                </div>
            <?php endwhile; ?>

            <h4>Add New Project</h4>
            <form method="post" enctype="multipart/form-data">
                <input type="text" name="new_title" class="editable-input" placeholder="Title" required>
                <textarea name="new_description" class="editable-input" placeholder="Description"></textarea>

                <!-- Tags as Circle Buttons for New Project -->
                <label><strong>Tags:</strong></label><br>
                <div class="tag-buttons">
                    <?php foreach($predefined_tags as $tag): ?>
                        <span class="tag-btn" data-tag="<?php echo $tag; ?>">
                            <?php echo $tag; ?>
                            <input type="checkbox" name="tags[]" value="<?php echo $tag; ?>" hidden>
                        </span>
                    <?php endforeach; ?>
                </div>
                <br>

                <input type="text" name="new_link" class="editable-input" placeholder="Link">
                <input type="file" name="new_image"><br><br>

                <button type="submit" name="add_project" class="button primary">Add Project</button>
            </form>
        </article>

        <style>
        .tag-btn {
            display: inline-block;
            padding: 5px 12px;
            margin: 5px 5px 5px 0;
            border: 1px solid #333;
            border-radius: 50px;
            cursor: pointer;
            user-select: none;
            background-color: #f0f0f0;
            transition: all 0.2s;
        }
        .tag-btn.active {
            background-color: #4CAF50;
            color: #fff;
            border-color: #4CAF50;
        }
        </style>

        <script>
        document.querySelectorAll('.tag-btn').forEach(function(btn){
            btn.addEventListener('click', function(){
                btn.classList.toggle('active');
                const checkbox = btn.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
            });
        });
        </script>



        <!-- Education -->
        <article id="education">
            <h2 class="major">Education & Certification</h2>
            <?php if(isset($msg_edu)) echo "<p style='color:green;'>$msg_edu</p>"; ?>

            <style>
                .skill-form-row {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 10px;
                }

                .skill-form-row input[type="text"] {
                    flex: 1;
                    padding: 0.5em;
                }

                .skill-category-card ul li form {
                    width: 100%;
                }
                .edu-radio label {
                    display: inline-block;
                    margin-right: 15px;
                    cursor: pointer;
                    user-select: none;
                }
                .edu-radio input[type="radio"] {
                    display: none;
                }
                .edu-radio span {
                    display: inline-block;
                    width: 18px;
                    height: 18px;
                    border: 1px solid #333;
                    margin-right: 5px;
                    vertical-align: middle;
                    text-align: center;
                    line-height: 18px;
                    font-weight: bold;
                }
                .edu-radio input[type="radio"]:checked + span::before {
                    content: "✓";
                    display: block;
                    color: #fff;
                    text-align: center;
                }
            </style>

            <?php
            $edu_entries = $conn->query("SELECT * FROM education WHERE is_active=1 ORDER BY display_order");
            while($e = $edu_entries->fetch_assoc()):
                $is_cert = (int)$e['is_certification']; 
            ?>
                <div class="education-card" style="text-align:center;">
                    <?php if(!empty($e['image_url'])): ?>
                        <img src="../uploads/<?php echo $e['image_url']; ?>" 
                            alt="Education Image"
                            style="width:200px; height:200px; object-fit:cover; margin-bottom:15px; border-radius:8px;">
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="edu_id" value="<?php echo $e['id']; ?>">

                        <input type="text" name="degree" value="<?php echo htmlspecialchars($e['degree']); ?>" class="editable-input" placeholder="Degree / Certification">
                        <input type="text" name="institution" value="<?php echo htmlspecialchars($e['institution']); ?>" class="editable-input" placeholder="Institution">

                        <input type="date" name="start_date" value="<?php echo $e['start_date']; ?>" class="editable-input">
                        <input type="date" name="end_date" value="<?php echo $e['end_date']; ?>" class="editable-input">

                        <textarea name="description" class="editable-input" placeholder="Description"><?php echo htmlspecialchars($e['description']); ?></textarea>

                        <!-- Education vs Certification -->
                        <div class="edu-radio" style="text-align:center;">
                            <label>
                                <input type="radio" name="is_certification" value="0" <?php if($is_cert === 0) echo "checked"; ?>>
                                <span></span> Education
                            </label>
                            <label>
                                <input type="radio" name="is_certification" value="1" <?php if($is_cert === 1) echo "checked"; ?>>
                                <span></span> Certification
                            </label>
                        </div><br>

                        <label>Update Image:</label>
                        <input type="file" name="image"><br><br>

                        <button type="submit" name="save_edu" class="button primary">Save</button>
                        <button type="submit" name="delete_edu" value="<?php echo $e['id']; ?>" class="button danger">Delete</button>
                    </form>
                </div>
            <?php endwhile; ?>

            <h4>Add New Education</h4>

            <form method="post" enctype="multipart/form-data" style="text-align:center;">
                <input type="text" name="new_degree" class="editable-input" placeholder="Degree / Certification" required>
                <input type="text" name="new_institution" class="editable-input" placeholder="Institution" required>

                <input type="date" name="new_start_date" class="editable-input">
                <input type="date" name="new_end_date" class="editable-input">

                <textarea name="new_description" class="editable-input" placeholder="Description"></textarea>

                <div class="edu-radio" style="text-align:center;">
                    <label>
                        <input type="radio" name="new_is_certification" value="0" checked>
                        <span></span> Education
                    </label>
                    <label>
                        <input type="radio" name="new_is_certification" value="1">
                        <span></span> Certification
                    </label>
                </div><br>
                <input type="file" name="new_image"><br><br>

                <button type="submit" name="add_edu" class="button primary">Add Education</button>
            </form>
        </article>


    </div>

    <footer id="footer">
        <p>&copy; <?php echo date("Y"); ?> Martinez Portfolio | Admin Dashboard</p>
    </footer>

</div>

<div id="bg"></div>
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/browser.min.js"></script>
<script src="../assets/js/breakpoints.min.js"></script>
<script src="../assets/js/util.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>