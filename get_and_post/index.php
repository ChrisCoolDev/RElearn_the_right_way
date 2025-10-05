<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>$_GET and $_POST</title>
</head>
<body class="px-4">
    <div class="wrapper mx-auto max-w-lg mt-6">
        <form action="index.php" method="post" class="space-y-3">
            <div class="flex flex-col">
                <label for="username" class="text-sm mb-1">Username</label>
                <input type="text" name="username" class=" border border-solid border-black rounded-none py-1 px-2 outline-none">
            </div>
            <div class="flex flex-col ">
                <label for="password" class="text-sm mb-1">Password</label>
                <input type="password" name="password" class=" border border-solid border-black rounded-none py-1 px-2 outline-none">
            </div>
            <button type="submit" class="text-center py-3 bg-black w-full text-white text-sm font-medium">Soumettre</button>
        </form>

        <div>
            <h2 class="text-md font-semibold mt-6">My credentials</h2>
            <?php
                $username = $_POST["username"];
                $password = $_POST["password"]; 
                echo "<p>{$username}</p><p>{$password}</p>"
            ?>
        </div>
    </div>
</body>
</html>

<?php 
    
?>