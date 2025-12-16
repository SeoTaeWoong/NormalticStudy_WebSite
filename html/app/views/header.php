        <?php 
            $authority = $_SESSION['authority'];
            $userName = $_SESSION['userName'];
         ?>
        <header>
            <div>
                <a class="btnHome" href="javascript:void(0)" onclick="RequestPage('<?php echo $filename ?>','Home');">SEO</a>
            </div>
            <div >
                <ul>
                    <?php 
                        if(empty($authority)){
                            echo "<li class='signIn'><a href='javascript:void(0)' onclick=\"RequestPage('index.php','SignIn', null);\">sign in</a></li>";
                            echo "<li class='signUp'><a href='javascript:void(0)' onclick=\"RequestPage('index.php','SignUp', null);\">sign up</a></li>";
                        }else{
                            echo "<li class='signIn'> $userName 님 </li>";
                            echo "<li class='signUp'><a href='javascript:void(0)' onclick=\"RequestPage('index.php','LogOut', null);\">Logout</a></li>";
                        }
                    ?>
                </ul>
            </div>
            <div class= "menubar">
                <ul>
                    <li>
                        <a href='javascript:void(0)' onclick='RequestPage("index.php", "Notice", null)';>공지사항</a>
                    </li>
                     <li>
                        <a href='javascript:void(0)' onclick='RequestPage("index.php", "Board", null)';>게시판</a>
                    </li>
                </ul>
            </div>
        </header>
