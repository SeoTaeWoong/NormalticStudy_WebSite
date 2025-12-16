<?php

    class jwt_stw{
        private $secretKey = "secretKey";

        public function __construct(){
            $this->secretKey = "secretKey";
        }

        function jwtCompare($token){
            $temp = explode(".", $token);

            $headBase64 = $temp[0];
            $payloadBase64 = $temp[1];
            $signatureBase64 = $temp[2];

            $compareSignatureBase64 = $this->base64url_encode(hash_hmac("sha256", "$hashBase64.$payloadBase64", $this->secretKey, true));

            // 위변조가 있으면
            if($signatureBase64 !== $compareSignatureBase64){
                return NULL;
            }

            $payload = base64_decode($payloadBase64);
            // 토큰 유효기간이 끝난경우
            if($payload["exp"] < getEXP(0)){
                return NULL;
            }

            return $payload;
        }

        private function getHeaderJson(){
            $header = array(
                "alg"=>"HS256",
                "typ"=>"JWT"
            );

            $jsonHead = json_encode($header);

            return $jsonHead;
        }
        private function getEXP($hour){
            return time() + (3600*$hour);
        }

        private function getPayloadJson($id, $name, $admin){
            $exp = $this->getEXP(1);
            $payload = array(
                "iss"=>"SeoWebServer",
                "exp"=>$exp,
                "id"=>$id,
                "name"=>$name,
                "https://seo.com/isAdmin"=> $admin
            );

            $jsonPayload = json_encode($payload);

            return $jsonPayload;
        }

        private function base64url_encode($data){
            $base64_temp = base64_encode($data);
            $base64_temp = str_replace("+", "-", $base64_temp);
            $base64_temp = str_replace("/", "_", $base64_temp);
            $base64url = str_replace("=", "", $base64_temp);

            return $base64url;
        }

        private function base64url_decode($data){
            $base64_temp = str_replace("-", "+", $data);
            $base64_temp = str_replace("_", "/", $base64_temp);
            $base64 = base64_decode($base64_temp);

            return $base64;
        }

        function newToken($id, $name, $admin){

            $headBase64 = $this->base64url_encode($this->getHeaderJson());
            $payloadBase64 = $this->base64url_encode($this->getPayloadJson($id, $name, $admin));
            $secretKey = mb_convert_encoding($this->secretKey, 'UTF-8');
            $msg = "$headBase64.$payloadBase64";
            $signatureBase64 = $this->base64url_encode(hash_hmac("sha256", $msg, $secretKey, true));
            
            $token = "$headBase64.$payloadBase64.$signatureBase64";
            return $token;
        }

        function renewToken($payload){
            $token;

            $headBase64 = $this->base64url_encode(getHeaderJson());
            $payloadBase64 = $this->base64url_encode($payload);
            $secretKey = mb_convert_encoding($this->primaryKey, 'UTF-8');
            $signature = hash_hmac("sha256", $headBase64.$payloadBase64, $secretKey, true);
            $signatureBase64 = $this->base64url_encode($signature);
            
            $token = $headBase64 . "." . $payloadBase64 . "." .$signatureBase64;
            return $token;
        }
    }

?>