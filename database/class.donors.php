<?php

class Donors {

    public $id;
    public $Fname;
    public $Sname;
    public $Lname;
    public $region;
    public $city;
    public $Birth;
    public $gender;
    public $bloodType;
    public $phoneNumber;
    public $email;
    public $password;
    public $address;

    public function getDonors($id) {
        $this->id = $id;

        try {
            $sql = "SELECT * FROM `donors` WHERE `donors`.`DonorID` = '" . $id ."'" ;
          
            $query = $db->query($sql);

            while($row = $db->fetchArray($query)) {
                
                $this->id = $row['DonorID'];
           
            }
        } catch(PDOException $e){
          echo "Error : " . $e->getMessage();
        }

        return $row;
    
    }

}

?>