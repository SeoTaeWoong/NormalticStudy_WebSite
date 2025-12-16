<?php
    require_once __DIR__ . '/../../core/controller.php';
    class BoardController extends Controller
    {
        
        public function Board()
        {
            $num = $_REQUEST['num'] === null ? 1 : (int)$_REQUEST['num'];
            $listCnt = $_REQUEST['cnt'] === null ? 5 : (int)$_REQUEST['cnt'];
            $searchKeyword = $_REQUEST['search'] === null ? "" : $_REQUEST['search'];

            $boardModel = $this->model('BoardModel');

            $minNum = ($num - 1) * $listCnt ;
            if($minNum < 0) $minNum = 0;
            
            $boardLists = $boardModel->getBoardList($minNum, $listCnt, $searchKeyword);
            
            $sendData = array();
            foreach($boardLists as $boardList){
                $cnt = $boardList['num']-1;
                $seq = $boardList['seq'];
                $title = $boardList['title'];
                $userID = $boardList['userID'];
                $date = (explode(" ", $boardList['date']))[0];
                $count = $boardList['count'];
                
                $sendData[$cnt] = "<ul class='boardBody'> 
                <li class = 'number'>$seq</li>
                <li class = 'title clickTitle'>$title</li>
                <li class = 'user'>$userID</li>
                <li class = 'date'>$date</li>
                <li class = 'count'>$count</li>
                </ul>";
                
            }

            $boardCnt = $boardModel->getBoardCnt($searchKeyword);

            $totalBoardCnt = $boardCnt[0]["cnt"];
            $maxPageCnt = 5;
            $maxBoardPage = (int)(($totalBoardCnt+$maxPageCnt-1) / $listCnt);
            $boardPages = array();
            if($num <= $maxBoardPage){     
                $bFirstPage = false;
                $bLastPage = false;
                $nPages = $maxBoardPage;
                if($num + ($maxPageCnt/2) < $maxBoardPage){
                    $bLastPage = true;
                    $nPages = $num + ($maxPageCnt/2);
                }

                if($num > ($maxPageCnt/2)+1){
                    $bFirstPage = true;
                }

                
                $index = 0;
                if($bFirstPage === true){
                    $boardPages[$index++] = "<li class='pages firstPage'>1</li>";
                    $boardPages[$index++] = "<li> ... </li>";
                }

                $startNum = $num - (int)($maxPageCnt/2);
                if($startNum < 1) $startNum = 1;

                for($i = $startNum; $i <= $nPages; $i++ ){
                    if($i == $num){
                        $boardPages[$index++] = "<li class='pages boardPage' style='color:orange;'>$i</li>";
                    }else{
                        $boardPages[$index++] = "<li class='pages boardPage'>$i</li>";
                    }
                    
                }

                if($bLastPage === true){
                    $boardPages[$index++] = "<li> ... </li>";
                    $boardPages[$index++] = "<li class='pages lastPage'>$maxBoardPage</li>";
                }
                
            }

            $this->view('board', ['boardLists' => $sendData, 'boardPages' => $boardPages, 'searchKeyword' => $searchKeyword]);
        }

        public function ActionBoardSearch()
        {
            $this->Board();
        }

        public function BoardInfo()
        {
            $seq = $_REQUEST['seq'];
            $id = $_SESSION['userID'];

            $boardModel = $this->model('BoardModel');

            $boardDataDB = $boardModel->getBoardInfo($seq);

            $boardData = array();

            $boardData[0] = $boardDataDB[0]["seq"];
            $boardData[1] = $boardDataDB[0]["title"];
            $boardData[2] = $boardDataDB[0]["content"];
            $boardData[3] = $boardDataDB[0]["userID"];
            $boardData[4] = $boardDataDB[0]["date"];
            $boardData[5] = $boardDataDB[0]["count"];

            $boardOptionBtn =   "<div id='buttons'>
                                    <input type='button' id='boardModify' value='수정' onclick=\"RequestPage('index.php','BoardModify', {seq:$seq});\">
                                    <input type='button' id='boardDelete' value='삭제' onclick=\"RequestPage('index.php','BoardDelete', null);\">
                                </div>";

            $this->view('boardInfo', ["boardData"=> $boardData, "boardOptionBtn"=> $boardOptionBtn]);
        }

        public function BoardWrite()
        {
            $this->view('boardWrite',[]);
        }

        public function ActionBoardWrite()
        {
            $title = $_REQUEST['title'];
            $content = $_REQUEST['content'];
            $fileCnt = count($_FILES['files']['name']);
            $id = $_SESSION["userID"];
            $dateTime = new DateTime();
            $date = $dateTime->format("Y-m-d H:i:s.u");

            $userModel = $this->model('UserInfoModel');
            $userSeq = $userModel->getUserSeq($id)[0]['seq'];

            $boardModel = $this->model('BoardModel');
            $retBoardWrite = $boardModel->boardWrite($title, $content, $userSeq, $date);
            $boardSeq = $boardModel->getBoardSeq($userSeq, $date);
            for($cnt = 0; $cnt < $fileCnt; $cnt++){
                if($retBoardWrite === true){
                    if(isset($_FILES['files']['name'][$cnt])){
                        // 첨부파일 저장 로직
                        $dateTime->format("Y-m-d H:i:s.u");
                        $uploadDir = '../uploads/board/'.$id.'/'.$boardSeq.'/';
                        $fileName = $date.'-'.$_FILES['files']['name'][$cnt];
                        $fileFullPath = $uploadDir.$fileName;
                        if(!file_exists($uploadDir)){
                            mkdir($uploadDir, 0777, true);
                        }

                        move_uploaded_file($_FILES['files']['tmp_name'][$cnt], $fileFullPath);

                        $boardModel->boardFileWrite($fileFullPath ,$boardSeq);
                    }
                }else{
                    if($boardSeq !== false){
                        // 보드 삭제 로직
                    }
                }
            }
            
            $this->board();
        }


         public function BoardModify()
        {
            $seq = $_REQUEST['seq'];
            $boardModel = $this->model('BoardModel');

            $boardDataDB = $boardModel->getBoardInfo($seq);

            $boardData = array();

            $boardData[0] = $boardDataDB[0]["seq"];
            $boardData[1] = $boardDataDB[0]["title"];
            $boardData[2] = $boardDataDB[0]["content"];
            $boardData[3] = $boardDataDB[0]["userID"];
            $boardData[4] = $boardDataDB[0]["date"];
            $boardData[5] = $boardDataDB[0]["count"];

            $this->view('boardModify',["boardData"=> $boardData]);
        }

        public function ActionBoardUpdate()
        {
            $seq = $_REQUEST['seq'];
            $title = $_REQUEST['title'];
            $content = $_REQUEST['content'];
            $files = $_FILES['files'];
            $id = $_SESSION["userID"];
            $dateTime = new DateTime();
            $date = $dateTime->format("Y-m-d H:i:s.u");

            $userModel = $this->model('UserInfoModel');
            $userSeq = $userModel->getUserSeq($id)[0]['seq'];

            $boardModel = $this->model('BoardModel');
            $retBoardWrite = $boardModel->boardUpdate($seq, $title, $content, $userSeq, $date);
            $boardSeq = $boardModel->getBoardSeq($userSeq, $date);
            
            $this->boardInfo();
        }


        public function ActionBoardDelete()
        {
            $title = $_REQUEST['title'];
            $content = $_REQUEST['content'];
            $boardSeq = $_REQUEST['seq'];
            $files = $_FILES['files'];
            $id = $_SESSION["userID"];
            $dateTime = new DateTime();
            $date = $dateTime->format("Y-m-d H:i:s.u");

            $userModel = $this->model('UserInfoModel');
            $userSeq = $userModel->getUserSeq($id)[0]['seq'];

            $boardModel = $this->model('BoardModel');
            $ret = $boardModel->checkBoard($boardSeq, $userSeq);

            $boardModel->boardDelete($boardSeq);
            
            
            $this->view('board',[]);
        }

     
    }

?>