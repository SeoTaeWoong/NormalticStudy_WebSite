<?php
     require_once __DIR__ . '/../../core/model.php';
    class BoardModel extends Model
    {

        public function getBoardList($minNum, $listCnt, $searchKeyword)
        {
            $stmt = $this->db->prepare("select @num:=@num+1 as num, b.seq, b.title, a.userID, b.date, b.count from boardTB b join userTB as a ON a.seq = b.userSeq where (@num:=0)=0 and b.title like :searchKeyword order by b.seq desc limit :minNum, :listCnt;");
            $stmt->bindValue(":minNum", $minNum, PDO::PARAM_INT);
            $stmt->bindValue(":listCnt", $listCnt, PDO::PARAM_INT);
            $stmt->bindValue(":searchKeyword", "%$searchKeyword%", PDO::PARAM_STR);

            // mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            // $mysqli = new mysqli('localhost', 'stw', 'qwe1234', 'seoDB');
            // $stmt = $mysqli->prepare("select @num:=@num+1 as num, b.seq, b.title, a.userID, b.date, b.count from boardTB b join userTB as a ON a.seq = b.userSeq where (@num:=0)=0 and b.title like ? order by b.seq desc limit ?, ?;");
            // $key = "%$searchKeyword%";
            // mysqli_stmt_bind_param(false, 'sii', $key, $minNum,  $listCnt);
            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);

                // mysqli_stmt_execute($stmt);
                // mysqli_stmt_bind_result($stmt, $num, $seq, $title, $userID, $date, $count);

                // $ret = array();
                // $i = 0;
                // while(mysqli_stmt_fetch($stmt)){
                //     $ret[$i]=[
                //         "num"=>$num,
                //         "seq"=>$seq,
                //         "title"=>$title,
                //         "userID"=>$userID,
                //         "date"=>$date,
                //         "count"=>$count
                //     ];

                //     $i+=1;
                // }
                // return $ret;

            }catch(Exception $e){
                return false;
            }
        }

        

        public function getBoardInfo($seq)
        {
            $stmt = $this->db->prepare("select b.seq, b.title, b.content, u.userID, b.date, b.count from boardTB b join userTB as u ON b.userSeq = u.seq where b.seq = :seq;");
            $stmt->bindValue(":seq", (int)$seq, PDO::PARAM_INT);

            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                return false;
            }
        }

        public function getBoardCnt($searchKeyword)
        {
            $stmt = $this->db->prepare("select count(*) as cnt from boardTB where title like :searchKeyword");
            $stmt->bindValue(":searchKeyword", "%$searchKeyword%", PDO::PARAM_STR);
            
            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                return false;
            }
        }

        public function boardWrite($title, $content, $userSeq, $date){
            $stmt = $this->db->prepare("insert into boardTB (title, content, userSeq, date) value(:title, :content, :userSeq, :date)");
            $stmt->bindValue(":title", $title, PDO::PARAM_STR);
            $stmt->bindValue(":content", $content, PDO::PARAM_STR);
            $stmt->bindValue(":userSeq", $userSeq, PDO::PARAM_INT);
            $stmt->bindValue(":date", $date, PDO::PARAM_STR);

            try{
                $stmt->execute();
                return true;
            }catch(Exception $e){
                return false;
            }
        }

         public function boardUpdate($seq, $title, $content, $userSeq){
            $stmt = $this->db->prepare("update boardTB set  title = :title, content = :content where seq = :seq");
            $stmt->bindValue(":title", $title, PDO::PARAM_STR);
            $stmt->bindValue(":content", $content, PDO::PARAM_STR);
            $stmt->bindValue(":seq", $seq, PDO::PARAM_INT);

            try{
                $stmt->execute();
                return true;
            }catch(Exception $e){
                return false;
            }
        }

        public function checkBoard($boardSeq, $userSeq)
        {
            $stmt = $this->db->prepare("select seq from boardTB where seq = :boardSeq and userSeq = :userSeq order by seq desc");
            $stmt->bindValue(":boardSeq", $boardSeq, PDO::PARAM_INT);
            $stmt->bindValue(":userSeq", $userSeq, PDO::PARAM_STR);

            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                return false;
            }
        }

        public function getBoardSeq($userSeq, $date)
        {
            $stmt = $this->db->prepare("select seq from boardTB where userSeq = :userSeq and date = :date order by seq desc");
            $stmt->bindValue(":userSeq", $userSeq, PDO::PARAM_INT);
            $stmt->bindValue(":date", $date, PDO::PARAM_STR);

            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                return false;
            }
        }

        public function boardFileWrite($filePath, $boardSeq)
        {
            $stmt = $this->db->prepare("insert into boardFileTB (filePath, boardSeq) value(:filePath, :boardSeq)");
            $stmt->bindValue(":filePath", $filePath, PDO::PARAM_STR);
            $stmt->bindValue(":boardSeq", $boardSeq, PDO::PARAM_INT);

            try{
                $stmt->execute();
                return true;
            }catch(Exception $e){
                return false;
            }
        }

        public function boardDelete($boardSeq)
        {
            $stmt = $this->db->prepare("delete from boardTB where seq = :boardSeq");
            $stmt->bindValue(":boardSeq", $boardSeq, PDO::PARAM_INT);

            try{
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                return false;
            }
        }


    }

?>