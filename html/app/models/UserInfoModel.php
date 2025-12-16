<?php
     require_once __DIR__ . '/../../core/model.php';
    class UserInfoModel extends Model
    {

        public function getAllUsers()
        {
            $stmt = $this->db->query("select seq, userID, userName, userMail from userTB");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }

        public function checkUser_no_guard($id, $pw)
        {
            $filter = "'or'";
            $ret = strstr($id, $filter);
            if($ret == true) return array();

            $stmt = $this->db->query("select userName from userTB where userID = '$id' and userPW = '$pw'");

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function checkUser($id, $pw)
        {
            $stmt = $this->db->prepare("select userName from userTB where userID = :id and userPW = :pw");
            $stmt->bindValue(":id", $id, PDO::PARAM_STR);
            $stmt->bindValue(":pw", $pw, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getUserInfo($id)
        {
            $stmt = $this->db->prepare("select * from userTB where userID = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getUserInfo_no_guard($id)
        {
            $stmt = $this->db->query("select * from userTB where userID = '$id'");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public function getCountUserID($id)
        {
            $stmt = $this->db->prepare("select count(*) as cnt from userTB where userID = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function signUp($id, $pw, $name, $tel, $email, $date){
            $stmt = $this->db->prepare("insert into userTB (userID, userPW, userName, userMail, userPhon, userSignUpDate) value(:id, :pw, :name, :email, :tel, :date)");
            $stmt->bindValue(":id", $id, PDO::PARAM_STR);
            $stmt->bindValue(":pw", $pw, PDO::PARAM_STR);
            $stmt->bindValue(":name", $name, PDO::PARAM_STR);
            $stmt->bindValue(":email", $email, PDO::PARAM_STR);
            $stmt->bindValue(":tel", $tel, PDO::PARAM_STR);
            $stmt->bindValue(":date", $date, PDO::PARAM_STR);

            try{
                $stmt->execute();
                return true;
            }catch(Exception $e){
                return false;
            }
        }

        public function getUserSeq($id)
        {
             $stmt = $this->db->prepare("select seq from userTB where userID = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

?>