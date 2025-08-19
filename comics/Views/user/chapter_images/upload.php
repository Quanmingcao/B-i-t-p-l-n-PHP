<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Container form */
        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        /* Label */
        form label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* Input file */
        form input[type="file"] {
            display: block;
            margin-top: 5px;
        }

        /* Button */
        .btn {
            padding: 8px 16px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        /* Hover effect cho button */
        .btn:hover {
            background-color: #2980b9;
        }

        /* Margin cho div bên trong form */
        form div {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

</body>

</html>
<h2>Upload ảnh cho chapter ID: <?= $chapter_id ?></h2>
<form action="index.php?action=user_chapter_images_store" method="post" enctype="multipart/form-data"> <input
        type="hidden" name="chapter_id" value="<?= $chapter_id ?>">
    <div> <label>Chọn nhiều ảnh</label><br> <input type="file" name="images[]" multiple accept="image/*"> </div> <br>
    <button type="submit" class="btn">Upload ảnh</button>
</form>