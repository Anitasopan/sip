<?php
require_once("../config/connection.php");
class Login{
    private $conn;
    
    function __construct() {
        $db = new Connection();
        $this->conn = $db->connect();
    }
    function loginInsert($data) {
        // print_r($data);
        // die();
        $email = $data['email'];
        $password = $data['password'];
        //$query = "Select email,password From login";
        $query = "SELECT email, password FROM login WHERE email = ? AND password = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ss", $email,$password);
            $stmt->execute();
            $message = "";
            $success = "";
            $result = $stmt->get_result();
        // print_r($result);die();
            if ($result->num_rows > 0) {

                $row = $result->fetch_assoc();
                // print_r($row['password']);die();
                if ($password === $row['password']) {
                    // echo "3";
                    $message = "Successfully";
                    $success = true;
                    //return $success;
                } else {
                    
                    // echo "2";
                    $message = "Invalid";
                    $success = false;
                    //return $success;
                }

            } else {
                // echo "1";
                $message = "Invalid";
                $success = false;
                //return $success;
            }
            return [
                'success' => $success,
                'message' => $message
            ];
    // ---------------------------------
        

    }
}



?>