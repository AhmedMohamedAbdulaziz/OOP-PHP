<?php
class User{
    private $id;
    private $name;
    public function __construct($id,$name){
        $this->id=$id;
        $this->name=$name;
    }
    public function displayInfo(){
        echo "ID: {$this->id}<br";
        echo "Name: {$this->name}<br";
    }

}
?>