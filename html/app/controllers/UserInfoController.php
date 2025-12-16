<?php
    require_once __DIR__ . '/../../core/controller.php';
    class UserInfoController extends Controller
    {

        public function SignIn(){
            $this->view('signIn', []);
        }

        public function SignUp(){
            $this->view('signUp', []);
        }

        public function LogOut(){
            
            $_SESSION['authority'] = '';
            $_SESSION['userID'] = '';
            $_SESSION['userName'] = '';
            session_destroy();
            
            $this->view('home', []);
        }

        public function LogOutJWT(){
            
            //어떻게 토큰을 없애지?
            $_SESSION['authority'] = '';
            $_SESSION['userID'] = '';
            $_SESSION['userName'] = '';
            session_destroy();
            
            $this->view('home', []);
        }

        public function ActionSignInJWT(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];
       
            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->checkUser($id, $pw);
            $userName = $userInfo[0]['userName'];
            if(empty($userName)){
                $this->view('SignIn', [['userID'=>$id, 'userPW'=>$pw]]);
            }else{

                $auth = $id === "admin" ? true : false;

                $jwt = new jwt_stw();
                $token = $jwt->newToken($id, $pw, $auth);
                header("Authorization:$token");
                $this->view('Home', []);
            }
        }

        public function ActionSignIn(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];
       
            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->checkUser_no_guard($id, $pw);
            $userName = $userInfo[0]['userName'];
            if(empty($userName)){
                $_SESSION['authority']='';
                $_SESSION['userID'] = '';
                $_SESSION['userName'] = '';
                $this->view('SignIn', ['userID'=>$id, 'userPW'=>$pw]);
            }else{
                $s_id1 = session_id();
                session_destroy();
                session_regenerate_id(true);
                $s_id2 = session_id();
                session_start();
                $s_id3 = session_id();
                setcookie('PHPSESSID', session_id(), time()+(3600)*3, "/");

                $auth = $id === "admin" ? "admin" : "member";
                $_SESSION['authority'] = $auth;
                $_SESSION['userID'] = $id;
                $_SESSION['userName'] = $userName;

                if($_SESSION['authority'] === 'admin')
                {
                    $userInfo = $userModel->getAllUsers();
                    $this->view('home', ['userInfo'=>$userInfo]);
                }else
                {
                    $this->view('home', []);
                }
            }
        }

        public function ActionSignInHash(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];
       
            $hashPW = md5($pw);

            $userModel = $this->model('UserInfoModel');

            $userInfo = $userModel->checkUser($id, $hashPW);
            $userName = $userInfo[0]['userName'];
            if(empty($userName)){
                $_SESSION['authority']='';
                $_SESSION['userID'] = '';
                $_SESSION['userName'] = '';
                $this->view('SignIn', );
            }else{
                $s_id1 = session_id();
                session_destroy();
                session_regenerate_id(true);
                $s_id2 = session_id();
                session_start();
                $s_id3 = session_id();
                setcookie('PHPSESSID', session_id(), time()+(3600)*3, "/");

                $auth = $id === "admin" ? "admin" : "member";
                $_SESSION['authority'] = $auth;
                $_SESSION['userID'] = $id;
                $_SESSION['userName'] = $userName;

                if($_SESSION['authority'] === 'admin')
                {
                    $userInfo = $userModel->getAllUsers();
                    $this->view('home', ['userInfo'=>$userInfo]);
                }else
                {
                    $this->view('home', []);
                }
            }
        }

        public function ActionSignInHashNewLine(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];
       
            $hashPW = md5($pw);

            $userModel = $this->model('UserInfoModel');

            $userInfo = $userModel->checkUser($id, $hashPW);
            $userName = $userInfo[0]['userName'];
            if(empty($userName)){
                $_SESSION['authority']='';
                $_SESSION['userID'] = '';
                $_SESSION['userName'] = '';
                $this->view('SignIn', ['userID'=>$id, 'userPW'=>$pw]);
            }else{
                $s_id1 = session_id();
                session_destroy();
                session_regenerate_id(true);
                $s_id2 = session_id();
                session_start();
                $s_id3 = session_id();
                setcookie('PHPSESSID', session_id(), time()+(3600)*3, "/");

                $auth = $id === "admin" ? "admin" : "member";
                $_SESSION['authority'] = $auth;
                $_SESSION['userID'] = $id;
                $_SESSION['userName'] = $userName;

                if($_SESSION['authority'] === 'admin')
                {
                    $userInfo = $userModel->getAllUsers();
                    $this->view('home', ['userInfo'=>$userInfo]);
                }else
                {
                    $this->view('home', []);
                }
            }
        }

        public function ActionSignIn2(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];
       
            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->getUserInfo_no_guard($id);

            if($userInfo[0]['userPW'] == $pw){
                $userName = $userInfo[0]['userName'];
                if(empty($userName)){
                    $_SESSION['authority']='';
                    $_SESSION['userID'] = '';
                    $_SESSION['userName'] = '';
                    $this->view('SignIn', ['userID'=>$id, 'userPW'=>$pw]);
                }else{

                    $auth = $id === "admin" ? "admin" : "member";
                    $_SESSION['authority'] = $auth;
                    $_SESSION['userID'] = $id;
                    $_SESSION['userName'] = $userName;

                    if($_SESSION['authority'] === 'admin')
                    {
                        $userInfo = $userModel->getAllUsers();
                        $this->view('home', ['userInfo'=>$userInfo]);
                    }else
                    {
                        $this->view('home', []);
                    }
                }
            }else{
                $_SESSION['authority']='';
                $_SESSION['userID'] = '';
                $_SESSION['userName'] = '';
                $this->view('SignIn', ['userID'=>$id, 'userPW'=>$pw]);
            }
        }

        public function ActionSignIn2Hash(){
            $id = $_REQUEST['userID'];
            $pw = $_REQUEST['userPW'];

            $hashPW = md5($pw);
       
            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->getUserInfo($id);

            if($userInfo['userPW'] == $hashPW){
                $userName = $userInfo[0]['userName'];
                if(empty($userName)){
                    $_SESSION['authority']='';
                    $_SESSION['userID'] = '';
                    $_SESSION['userName'] = '';
                    $this->view('SignIn', ['userID'=>$id, 'userPW'=>$pw]);
                }else{

                    $auth = $id === "admin" ? "admin" : "member";
                    $_SESSION['authority'] = $auth;
                    $_SESSION['userID'] = $id;
                    $_SESSION['userName'] = $userName;

                    if($_SESSION['authority'] === 'admin')
                    {
                        $userInfo = $userModel->getAllUsers();
                        $this->view('home', ['userInfo'=>$userInfo]);
                    }else
                    {
                        $this->view('home', []);
                    }
                }
            }
        }


        public function CheckID(){
            $id = $_REQUEST['data'];

            if(strlen($id) < 5){
                echo 1;
                return;
            }

            $check = false;
            $arr = str_split($id);
            foreach($arr as $char){
                if(ord($char) >= 65 && ord($char) <= 90 || ord($char) >= 97 && ord($char) <= 122 || ord($char) >= 48 && ord($char) <=57){
                    $check = false;
                }else{
                    $check = true;
                    break;
                }
            }

            if($check == true){
                echo 1;
                return;
            }

            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->getCountUserID($id);
            $sendData = $userInfo[0]['cnt'];
            echo $sendData;
        }

        public function SignUpRequest(){
            $id = $_REQUEST['signUpID'];
            $pw = $_REQUEST['signUpPW'];
            $name = $_REQUEST['signUpName'];
            $tel = $_REQUEST['signUpTel'];
            $email = $_REQUEST['signUpEmail'];
            $date = date("Y-m-d");

            $userModel = $this->model('UserInfoModel');
            $userInfo = $userModel->signUp($id, $pw, $name, $tel, $email, $date);
            echo $userInfo;
        }

        public function Notice(){
            $this->view("notice",[]);
        }
        
        public function Board(){
            $this->view("board",[]);
        }
    }

?>