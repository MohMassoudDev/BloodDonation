<?php

class validation {

    public $data;

    public $max;

    public function test_input($data) {
        $this->data = $data;
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    public function checkName($data) {
        $this->data = $this->test_input($data);
        if (!preg_match("/^[a-zA-Z ]*$/",$data)) {
            $nameErr = "Only letters and white space allowed";
            echo $nameErr . "<br>";
            return false;
        }
        
    }

    public function checkText($data) {
        $this->data = $this->test_input($data);
        if (!preg_match("/^[a-zA-Z ]*$/",$data)) {
            $textErr = "Only letters and white space allowed in Subject";
            echo $textErr . "<br>";
            return false;
        }
    }

    
    public function checkPass($data) {
        $this->data = $this->test_input($data);
        if (!preg_match("/^(?=.*[a-z)(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&-_.])[A-Za-z\d@$!%*#?&-_.]{8,}$/", $data)) {
            $textErr = "Must be Have Lower letters and Upper letters and One of Code letter like @ or # and Must be at least 9 Character allowed in Subject";
            echo $textErr . "<br>";
            return false;
        }
    }
    
    public function checkEmail($data) {
        $this->data = $this->test_input($data);
        if (!filter_var($data, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            echo $emailErr . "<br>";
            return false;
        }
    }

    public function checkNumber($data) {
        $this->data = $this->test_input($data);
        if (!filter_var($data,  FILTER_VALIDATE_INT)) {
            $phoneErr = "Invalid Phone Number Format";
            echo $phoneErr . "<br>";
            return false;
        }

        if(preg_match("/^9[0-9]{8}$/", $data)) {
            $phoneErr = "good number";
            echo $phoneErr . "<br>";
        } elseif(preg_match("/^1[0-9]{8}$/", $data)){
            $phoneErr = "good number";
            echo $phoneErr . "<br>";
        } else {
            $phoneErr = "wrong number";
            echo $phoneErr . "<br>";
            return false;    
        }
         
         
    }

    public function checkLengthNumber($data) {
        $this->data = $this->test_input($data);
        $this->max = 9;
        if ($data < $this->max) {
            $lenghtErr = "Invalid Phone Number is Less Than " . $this->max . "<br>Please Write Correct Number.<br>";
            echo $lenghtErr;
            return false;
        }
    }
}


?>