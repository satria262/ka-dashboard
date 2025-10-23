<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#101922]">
    <div class="flex bg-[#101922] justify-between">
        <?php include "components/sidebar.html" ?>

        <div class="none"></div>
        <div class="w-8126/10000 flex flex-col items-center pt-0 space-y-[27px]">
            <?php include "components/navbar.html" ?>
            <?php include "components/profile.html"?>
            <div class="flex w-956/1000 justify-between space-x-[24px]">
                <div class="flex flex-col  w-6591/10000 space-y-10">
                <?php include "components/dashboard.html" ?>
                <?php include "components/table.html" ?>
                </div>
                <?php include "components/schedule.html" ?>
            </div>
        </div>  
    </div>
</body>
</html>