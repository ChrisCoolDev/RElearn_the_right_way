<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Mathematics operations</title>
</head>
<body class="px-4">
    <div class="wrapper mx-auto max-w-lg mt-6">
        <h1 class="text-lg font-medium mb-4">My little calculator</h1>
        <form action="index.php" method="post" class="space-y-3">
            <div class="flex flex-col">
                <label for="value1" class="text-sm mb-1">Enter the first value</label>
                <input type="text" name="value1" class=" border border-solid border-black rounded-none py-1 px-2 outline-none">
            </div>
            <div class="flex flex-col ">
                <label for="value2" class="text-sm mb-1">Enter the second value</label>
                <input type="text" name="value2" class=" border border-solid border-black rounded-none py-1 px-2 outline-none">
            </div>
            <div>
                <button type="submit" class="text-center py-3 bg-black w-full text-white text-sm font-medium">answer</button>
            </div>
        </form>

        <div>
            <h2 class="text-md font-semibold mt-6">My credentials</h2>
            <?php
                $value1 = $_POST["value1"];
                $value2 = $_POST["value2"]; 
                //$answer = max($value1, $value2);
                //$answer = ceil($value1);
                //$answer = floor($value1);
                //$answer = min($value1, $value2);
                $answer = rand(1, 100);
                //$answer = pow($value1, $value2);
                //
                echo "<h2>Answer :</h2><p>{$answer}</p>"
            ?>
        </div>
    </div>
</body>
</html>

<?php 
    
?>