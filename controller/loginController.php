<?php

require_once("../model/login.php");
class LoginController {
     private $login;
    function __construct(){
        
        $this->login = new Login();
    }
    public function loginSaveData($data) {
        $loginSend = $this->login->loginInsert($data);
        return $loginSend;
    }

}


?>