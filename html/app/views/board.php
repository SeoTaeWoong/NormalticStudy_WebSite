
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
                <link rel="stylesheet" href="/app/views/css/board.css">
            </head>

            <main>
                <div class="rightBox">
                    <?php    
                        if(!empty($authority)){
                            //echo "<li class='signIn'><a href='javascript:void(0)' onclick="."RequestPage('$filename','SignIn');".">sign in</a></li>";
                        echo '<input type="button" id="writeBtn" value="글쓰기" onclick='."RequestPage('$filename','BoardWrite');".">";
                        }
                    ?>
                </div>
                <div class="boardList">
                    <ul class="boardHead">
                        <li class = "number">글 번호</li>
                        <li class = "title">제목</li>
                        <li class = "user">글쓴이</li>
                        <li class = "date">작성일</li>
                        <li class = "count">조회수</li>
                    </ul>
                    <?php
                        foreach($boardLists as $boardList){
                            echo $boardList;
                        }
                    ?>
                </div>
                <div class="boardPage">
                    <?php echo "<input type='hidden' class='searchKeyword' value='$searchKeyword'>"; ?>
                    <ul>
                        <?php
                            foreach($boardPages as $boardPage){
                                echo $boardPage;
                            }
                        ?>
                        <?php
                            $img = "aa.jpg' onerror='alert(1);'";
                            echo "<br>".htmlspecialchars("<div>kekekekekekeke</div>")."<br><img src='$img'>"
                        ?>
                    </ul>
                </div>
                <div class="boardSearch">
                    <form action="index.php">
                        <input type="hidden" name="page" value="ActionBoardSearch">
                        <input type="text" name="search" id="search">
                        <input type="submit" class="btnSearch" value="검색">
                    </form>
                </div>
            </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>
    </body>
    
    <script src="/app/views/js/Board.js"> </script>

</html>