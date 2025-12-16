<?php
    require_once __DIR__ . '/../../core/controller.php';
    class MainController extends Controller
    {

        public function Home()
        {   
            $this->view('home', []);
        }

    }

?>