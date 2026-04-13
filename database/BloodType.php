<?php

class BloodType {

    public $blood_id;
    public $blood_type;
    public $blood_describtion;


    public function insertBloodType($bloodID, $bloodType, $bloodDescribtion) {
        $this->$blood_id            = $bloodID ;
        $this->$blood_type          = $bloodType;
        $this->$blood_describtion   = $bloodDescribtion;

        
    }

    public function getBloodType(){


        try {
            $sql = "SELECT `bloodName` FROM `bloodtype`;";
          
            $query = $db->query($sql);

            while($row = $db->fetchArray($query)) {
      
           $row = $row['bloodName']; 
        
          }
        } catch(PDOException $e){
          echo "Error : " . $e->getMessage();
        }

        return $row;
    }


    public function getBloodTypeDescription($name){

        $this->blood_type = $name;

        try {
            $sql = "SELECT `bloodDesription` FROM `bloodtype` WHERE `bloodName` = '" . $name . "'";
          
            $query = $db->query($sql);

            while($row = $db->fetchArray($query)) {
      
           $row = $row['bloodDesription']; 
        
          }
        } catch(PDOException $e){
          echo "Error : " . $e->getMessage();
        }

        return $row;
    }
}

?>