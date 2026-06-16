<?php
class Teacher extends User{
    private $department;
    public function __construct($id,$name,$department){
        parent::__construct($id,$name);
        $this->department=$department;
    }
    public function displayInfo()
    {
        parent::displayInfo();
        echo "Subject: {$this->department}<br";
    }
}
?>