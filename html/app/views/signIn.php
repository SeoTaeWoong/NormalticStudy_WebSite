<?php
    $filename = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/app/views/css/default.css">
        <link rel="stylesheet" href="/app/views/css/signIn.css">
        <script src="/app/views/js/Request.js"> </script>
    </head>
    <body class="contents">

        <?php require_once __DIR__ . "/../../app/views/header.php"; ?>

        <main>
            <div>
                <h3>SignIn </h3>
            </div>
            <form class="signInForm" action=<?php echo $filename ?> method="post">
                <table>
                    <tr> 
                        <td>
                            ID
                        </td>
                        <td>
                            <input type="text" id="userID" name="userID" size="20" value=<?php echo $userID ?>>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            PW
                        </td>
                        <td>
                            <input type="password" id="userPW" name="userPW" size="20" value=<?php echo $userPW ?>>
                        </td>
                    </tr>
                </table>
                <input type="hidden" name="page" value="ActionSignIn" >
                <div>
                    <button class="btnSignIn" id="btnSignIn">Sign In</button>
                </div>
            </form>
            <div class = help>
                <span>Don't have a user account?</span> 
                <a href="javascript:void(0)" onclick="RequestPage('<?php echo $filename ?>','SignUp');">Sign Up</a>
            </div>

        </main>
        <?php require_once __DIR__ . "/../../app/views/footer.php"; ?>
                            
    </body>
    
</html>