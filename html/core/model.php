<?php

    class Model{
        protected $db;

        public function __construct()
        {
            try{
                $this->db = new PDO('mysql:host=localhost; dbname=seoDB; charset=utf8mb4', 'stw', 'qwe1234');
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
            }
        }
    }

?>