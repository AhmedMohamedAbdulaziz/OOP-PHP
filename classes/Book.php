<?php
class Book{
private $id;
private $title;
private $author;
private $isAvailable;

public function __construct($id,$title,$author,$isAvailable){
    $this->id=$id;
    $this->title=$title;
    $this->author=$author;
    $this->isAvailable=$isAvailable;
}
public function getId()
{
    return $this->id;
}

public function getTitle()
{
    return $this->title;
}

public function getIsAvailable()
{
    return $this->isAvailable;
}

public function setIsAvailable($status)
{
    $this->isAvailable = $status;
}
public function displayInfo(){
    echo "ID: {$this->id}<br>";
    echo "Title: {$this->title}<br>";
    echo "Author: {$this->author}<br>";
echo $this->isAvailable ? "Available" : "Borrowed" . "<br>";
}

}



?>