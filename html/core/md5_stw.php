<?php
    class MD5_STW{

        public $bitState = [];
        function getK(){
            $k = [];

            for($i = 0; $i < 64; $i++){
		        $k[$i] = floor(abs(sin($i+1)) * (2 ** 32));
	        }
            return $k;
        }

        function getF($round,$x,$y,$z){
            if($round === 0){
                return ($x & $y) | ((~$x) & $z);
            }else if($round === 1){
                return ($x & $z) | ($y & (~$z));
            }else if($round === 2){
                return $x ^ $z ^ $z;
            }else {
                return $y ^($x & (~$z));
            }
        }

        function getG($round,$i){
            $i = $round+1 * $i;
            if($round === 0){
                return i;
            }else if($round === 1){
                return (5*$i+1)%16;
            }else if($round === 2){
                return (3*$i+5)%16;
            }else {
                return (7*$i)%16;
            }
        }

        function leftRotate($x, $c){
            return (($x << $c) | ($x >> (32 - $c))) & 0xFFFFFFFF;
        }

        function md5($data){

            $bitState = [
                'a'=>0x67452301 ,
                'b'=>0xEFCDAB89 ,
                'c'=>0x98BADCFE ,
                'd'=>0x10325476
            ];

            $R = [
                0=>[7, 12, 17, 22, 7, 12, 17, 22, 7, 12, 17, 22, 7, 12, 17, 22],
                1=>[5, 9, 14, 20, 5, 9, 14, 20, 5, 9, 14, 20, 5, 9, 14, 20],
                2=>[4, 11, 16, 23, 4, 11, 16, 23, 4, 11, 16, 23, 4, 11, 16, 23],
                3=>[6, 10, 15, 21, 6, 10, 15, 21, 6, 10, 15, 21, 6, 10, 15, 21]
            ];
            
            $K = [];

            for($i = 0; $i < 64; $i++){
		        $K[$i] = floor(abs(sin($i+1)) * (2 ** 32));
	        }

            $blocks = $data;
            
            $length = strlen($data);
            $bitLength = $length * 8;

            $blocks = $blocks .pack("C", 0x80);


            while((strlen($blocks) % 64)  != 56){
                $blocks = $blocks .pack("C", 0x00);
            }

            $blocks = $blocks.pack("V2", $bitLength & 0xFFFFFFFF, $bitLength >> 32);;

            $messageBlocks = str_split($blocks, 64);

            foreach($messageBlocks as $messageBlock){
                $W = array_values(unpack('V16', $messageBlock));

                $a = $bitState['A'];
                $b = $bitState['B'];
                $c = $bitState['C'];
                $d = $bitState['D'];

                for($round = 0; $round < 4; $round++){
                    for($i = 0; $i < 16; $i++){
                        $f = getF($round, $b, $c,$d);
                        $g = getG($round, $i);

                        $temp = $d;
                        $d = $c;
                        $c = $b;
                        $b = $b + leftRotate($a + $f + $K[($round+1)*$i] + $W[$g] & 0xFFFFFFFF, $R[$round][$i]);
                        $a = $temp;
                    }
                }

                $bitState['A'] = ($bitState['A'] + $a) & 0xFFFFFFFF;
                $bitState['B'] = ($bitState['B'] + $b) & 0xFFFFFFFF;
                $bitState['C'] = ($bitState['C'] + $c) & 0xFFFFFFFF;
                $bitState['D'] = ($bitState['D'] + $d) & 0xFFFFFFFF;
                
            }
            
        }

        function getResult(){
            return sprintf("%08x%08x%08x%08x", $A, $B, $C, $D);
        }
    }

?>