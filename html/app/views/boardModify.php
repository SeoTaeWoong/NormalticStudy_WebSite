
<?php
    $filename = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/app/views/css/default.css">
        <link rel="stylesheet" href="/app/views/css/boardModify.css">
        <script src="/app/views/js/Request.js"> </script>
    </head>

    <body class="contents">
            

        <?php require_once __DIR__ . "/../../app/views/header.php"; ?>

            <head>
                
            </head>

            <main>
                <div class="head">
                    <h3>글쓰기</h3>
                </div>
                <form action="index.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="page" value="ActionBoardUpdate">
                    <input type="hidden" name="seq" value=<?php echo $boardData[0] ?>>
                    <div id ="contents">
                        <h5>- 제목 -</h5>
                        <input type="text" id="title" name="title" placeholder="제목 입력" value = <?php echo $boardData[1] ?>>
                        <h5>- 내용 -</h5>
                        <textarea id ="content" name="content" placeholder="내용 입력"><?php echo $boardData[2] ?></textarea>
                        <h5>- 파일 첨부 -</h5>
                        <input type="file" id="files" name="files" value="파일첨부" multiple files>
                    </div>
                    <div class="buttons">
                        <input type="submit" id="writeBtn" value="글 수정">
                    </div>
                </form>
            </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>
                
    </body>
    
</html>