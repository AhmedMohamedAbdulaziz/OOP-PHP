<?php
class Student extends User{
    private $grade;
    public function __construct($id,$name,$grade){
        parent::__construct($id,$name);
        $this->grade=$grade;
    }
    public function displayInfo(){
        parent::displayInfo();
        echo "Grade: {$this->grade}<br>";
    }
} 
?>