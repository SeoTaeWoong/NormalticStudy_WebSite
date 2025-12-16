
<?php
    $filename = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/app/views/css/default.css">
         <link rel="stylesheet" href="/app/views/css/boardInfo.css">
        <script src="/app/views/js/Request.js"> </script>
    </head>

    <body class="contents">
            

        <?php require_once __DIR__ . "/../../app/views/header.php"; ?>

            <main>
                <div class="head">
                    <h3>게시글</h3>
                </div>
                <form action="index.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="page" value="ActionBoardWrite">
                    <div id ="contents">
                        <div id = "title">
                            <?php 
                                echo $boardData[1];
                            ?>
                        </div>
                        <div id = "content">
                            <?php 
                                echo $boardData[2];
                            ?>
                        </div>
                        <div id = "files">

                        </div>
                        
                        

                        <?php
                            if($_SESSION['userID'] === $boardData[3]){
                                echo $boardOptionBtn;
                            }
                        ?>
                    </div>
                    <div id = "comments">

                    </div>
                </form>
            </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>
                
    </body>
    
</html>