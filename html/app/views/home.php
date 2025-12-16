
<?php
    $filename = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/app/views/css/default.css">
        <script src="/app/views/js/Request.js"> </script>
    </head>

    <body class="contents">

        <?php require_once __DIR__ . "/../../app/views/header.php"; ?>
            <head>
                <link rel="stylesheet" href="/app/views/css/home.css">
            </head>

            <main>
                <div>
                <?php 
                    if(empty($authority)){
                    }else if($authority === 'admin'){
                        echo '관리자님 환영합니다<br>';   
                    }else{
                        echo $userName .'님 환영합니다.<br>';
                    }
                ?>
                </div>
                
            </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>
                          
    </body>
    
</html>