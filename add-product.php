
<?php
require_once "config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $categoryName = trim($_POST["category_name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($categoryName === "") {
        $message = "Category Name आवश्यक आहे.";
        $messageType = "error";
    } elseif (!isset($_FILES["category_image"]) ||
              $_FILES["category_image"]["error"] !== UPLOAD_ERR_OK) {
        $message = "कृपया Category Image निवडा.";
        $messageType = "error";
    } else {

        $file = $_FILES["category_image"];

        if ($file["size"] > 5 * 1024 * 1024) {
            $message = "Image 5 MB पेक्षा कमी असावी.";
            $messageType = "error";
        } else {

            $imageInfo = getimagesize($file["tmp_name"]);

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png"  => "png",
                "image/webp" => "webp"
            ];

            $mimeType = $imageInfo["mime"] ?? "";

            if (!$imageInfo || !isset($allowedTypes[$mimeType])) {
                $message = "फक्त JPG, PNG किंवा WebP Image निवडा.";
                $messageType = "error";
            } else {

                $uploadDir = __DIR__ . "/images/categories/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $fileName = uniqid("category_", true) . "." .
                            $allowedTypes[$mimeType];

                $destination = $uploadDir . $fileName;
                $imagePath = "images/categories/" . $fileName;

                if (move_uploaded_file($file["tmp_name"], $destination)) {

                    try {
                        $sql = "INSERT INTO categories
                                (category_name, description, image)
                                VALUES (:name, :description, :image)";

                        $stmt = $conn->prepare($sql);

                        $stmt->execute([
                            ":name" => $categoryName,
                            ":description" => $description,
                            ":image" => $imagePath
                        ]);

                        $message = "Category यशस्वीरित्या सेव्ह झाली!";
                        $messageType = "success";

                    } catch (PDOException $e) {
                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $message = "Database Error: Category सेव्ह झाली नाही.";
                        $messageType = "error";
                    }

                } else {
                    $message = "Image Upload होऊ शकली नाही.";
                    $messageType = "error";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Category | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    font-family:'Poppins',sans-serif;
    background:#f8f1e7;
    color:#392326;
}

header {
    background:#50131d;
    color:white;
    padding:20px 7%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo {
    font-family:'Playfair Display',serif;
    font-size:30px;
    letter-spacing:4px;
    color:#e6c17b;
}

header a {
    color:white;
    text-decoration:none;
    font-size:13px;
}

.container {
    max-width:850px;
    margin:40px auto;
    padding:0 18px;
}

.card {
    background:white;
    border:1px solid #eadcc8;
    border-radius:14px;
    padding:35px;
    box-shadow:0 10px 35px #4b1b1910;
}

.heading {
    text-align:center;
    margin-bottom:30px;
}

.heading h1 {
    font-family:'Playfair Display',serif;
    color:#571824;
    font-size:32px;
}

.heading p {
    font-size:13px;
    color:#8b7770;
    margin-top:8px;
}

.group {
    margin-bottom:22px;
}

label {
    display:block;
    font-size:13px;
    font-weight:500;
    margin-bottom:8px;
    color:#54252b;
}

input, textarea {
    width:100%;
    padding:13px;
    border:1px solid #dfd1c1;
    border-radius:6px;
    font-family:inherit;
    font-size:13px;
    outline:none;
    background:#fffdf9;
}

input:focus, textarea:focus {
    border-color:#a77a35;
}

textarea {
    resize:vertical;
    min-height:110px;
}

button {
    width:100%;
    padding:15px;
    background:#591724;
    color:white;
    border:0;
    border-radius:6px;
    font-family:inherit;
    font-size:14px;
    letter-spacing:1px;
    cursor:pointer;
}

button:hover {
    background:#842b3a;
}

.preview {
    display:none;
    margin-top:12px;
    max-width:180px;
    max-height:180px;
    border-radius:8px;
    object-fit:cover;
}

.message {
    padding:13px;
    margin-bottom:20px;
    border-radius:6px;
    font-size:13px;
}

.success {
    background:#e5f5e9;
    color:#176b32;
}

.error {
    background:#fde8e8;
    color:#a21d1d;
}

@media(max-width:650px) {
    .card {
        padding:22px;
    }

    header {
        padding:18px 5%;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">TANISHQ</div>
    <a href="admin-login.php">← Admin Login</a>
</header>

<div class="container">

<div class="card">

<div class="heading">
    <h1>Add New Category</h1>
    <p>Enter jewellery category details below</p>
</div>

<?php if ($message !== ""): ?>
    <div class="message <?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <div class="group">
        <label>Category Name *</label>
        <input
            type="text"
            name="category_name"
            placeholder="e.g. Necklaces"
            required
        >
    </div>

    <div class="group">
        <label>Category Image *</label>
        <input
            type="file"
            name="category_image"
            id="categoryImage"
            accept="image/jpeg,image/png,image/webp"
            required
        >

        <img id="preview" class="preview" alt="Category preview">
    </div>

    <div class="group">
        <label>Category Description</label>
        <textarea
            name="description"
            placeholder="Enter category description..."
        ></textarea>
    </div>

    <button type="submit">SAVE CATEGORY</button>

</form>

</div>
</div>

<script>
const imageInput = document.getElementById("categoryImage");
const preview = document.getElementById("preview");

imageInput.addEventListener("change", function() {

    const file = this.files[0];

    if (!file) {
        preview.style.display = "none";
        return;
    }

    const allowed = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    if (!allowed.includes(file.type)) {
        alert("फक्त JPG, PNG किंवा WebP Image निवडा.");
        this.value = "";
        preview.style.display = "none";
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert("Image 5 MB पेक्षा कमी असावी.");
        this.value = "";
        preview.style.display = "none";
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.style.display = "block";
});
</script>

</body>
</html>
