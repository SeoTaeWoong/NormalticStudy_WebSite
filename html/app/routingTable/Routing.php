<?php
    class Routing{

        public $routes = [];

        public function __construct()
        {
            $this->routes = [
                'Home' => ['controller' => 'MainController', 'action'=>'Home', 'auth'=>'all'],
                'SignIn' => ['controller' => 'UserInfoController', 'action'=>'SignIn', 'auth'=>'guest'],
                'ActionSignIn' => ['controller' => 'UserInfoController', 'action'=>'ActionSignIn', 'auth'=>'guest'],
                'ActionSignInJWT' => ['controller' => 'UserInfoController', 'action'=>'ActionSignInJWT', 'auth'=>'guest'],
                'SignUp' => ['controller' => 'UserInfoController', 'action'=>'SignUp', 'auth'=>'guest'],
                'CheckID' => ['controller' => 'UserInfoController', 'action'=>'CheckID', 'auth'=>'guest'],
                'SignUpRequest' => ['controller' => 'UserInfoController', 'action'=>'SignUpRequest', 'auth'=>'guest'],
                'LogOut' => ['controller' => 'UserInfoController', 'action'=>'LogOut', 'auth'=>'member'],
                'Board' => ['controller' => 'BoardController', 'action'=>'Board', 'auth'=>'all'],
                'BoardInfo' => ['controller' => 'BoardController', 'action'=>'BoardInfo', 'auth'=>'all'],
                'BoardModify' => ['controller' => 'BoardController', 'action'=>'BoardModify', 'auth'=>'member'],
                'BoardWrite' => ['controller' => 'BoardController', 'action'=>'BoardWrite', 'auth'=>'member'],
                'ActionBoardWrite' => ['controller' => 'BoardController', 'action'=>'ActionBoardWrite', 'auth'=>'member'],
                'ActionBoardUpdate' => ['controller' => 'BoardController', 'action'=>'ActionBoardUpdate', 'auth'=>'member'],
                'ActionBoardDelete' => ['controller' => 'BoardController', 'action'=>'ActionBoardDelete', 'auth'=>'member'],
                'ActionBoardSearch' => ['controller' => 'BoardController', 'action'=>'ActionBoardSearch', 'auth'=>'all'],
                'Notice' => ['controller' => 'UserInfoController', 'action'=>'Notice', 'auth'=>'all']
            ];

        }

        function resolve( $page ){
            $auth = $_SESSION['authority'];

            if (!array_key_exists($page, $this->routes)) {
                return $this->routes['Home'];
            }

            $route = $this->routes[$page];

            //게스트가 아닌 사용자가 게스트 필드에 접근하는경우 홈으로 이동
            if($route === 'guest' && $auth !== '')
            {
                return $this->routes['Home'];
            }
            else if($route === 'member' && $auth !== 'member' && $auth !== "admin")
            {
                return $this->routes['SignIn'];
            }
            else if($route === 'admin' && $auth !== "admin")
            {
                return $this->routes['Home'];
            }

            return $route;
        }
    }

?>