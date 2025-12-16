<?php
    $filename = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/app/views/css/default.css">
        <link rel="stylesheet" href="/app/views/css/signUp.css">
        <script src="/app/views/js/Request.js"> </script>
        <script src="/app/views/js/SignUp.js"> </script>
    </head>

    <body class="contents">
        <?php require_once __DIR__ . "/../../app/views/header.php"; ?>

        <main>
            <div>
                <h3>SignUp</h3>
            </div>
            <form class="signUpForm" id="signUpForm" action=<?php echo $filename ?> method="post">
                <div class="tableStyle">
                    <ul class="inputArea">
                        <li class="inputLabel">ID <em>*</em></li>
                        <li class="inputText"><input type="text" id="inputID" name="id" ></li>
                        <li class="resultLabel" id="checkID"></li>
                    </ul>
                    <ul class="inputArea">
                        <li class="inputLabel">Password <em>*</em></li>
                        <li class="inputText"><input type="password" id="inputPW" name="password" ></li>
                        <li class="resultLabel" id="checkPW"></li>
                    </ul>
                    <ul class="inputArea">
                        <li class="inputLabel">Confirm Password <em>*</em></li>
                        <li class="inputText"><input type="password" id="inputRePW" name="rePassword" ></li>
                        <li class="resultLabel" id="checkRePW"></li>
                    </ul>
                    <ul class="inputArea">
                        <li class="inputLabel">Name <em>*</em></li>
                        <li class="inputText"><input type="text" id="inputName" name="inputName"></li>
                        <li class="resultLabel" id="checkName"></li>
                    </ul>
                    <ul class="inputArea">
                        <li class="inputLabel">Phon </li>
                        <li class="inputText"><input type="combo" class="tel" id="tel1" name="tel1" > - <input type="number" class="tel" id="tel2" name="tel2" > - <input type="number" class="tel" id="tel3" name="tel3" ></li>
                    </ul>
                    <ul class="inputArea">
                        <li class="inputLabel">Email Address <em>*</em></li>
                        <li class="inputText"><input type="text" id="emailID" name="emailID" > @ <input type="text" id="emailDomain" name="emailDomain" ></li>
                        <li class="resultLabel" id="checkEmail"></li>
                    </ul>
                    <ul class="sendArea">
                        <li >
                            <button type="button" class="btnSignUp" id='btnSignUp'>Sign Up</button>
                        </li>
                    </ul>
                </div>
            </form>
        </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>

    </body>
    
</html>