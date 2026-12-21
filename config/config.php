<?php

define("BASE_URL", "http://localhost/sip/");
require_once("../controller/loginController.php");
require_once("../config/connection.php");
$Conn = new Connection();
$login = new LoginController();
// Call class method
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkPage'])) {
    $checkPage = $_POST["checkPage"];
    if($checkPage === "login") {
        $loginSelect = $login->loginSaveData($_POST);
        //  return $loginSelect;
        if($loginSelect['success'] == true){
            // echo "1";
            echo json_encode( $loginSelect['message' ]);
            exit;
        }else{
            // echo "2";
            echo json_encode($loginSelect['message' ]);
            exit;
        }
    }
}
//print_r($loginSelect);die();
/* if(){
    
}
 */

?>