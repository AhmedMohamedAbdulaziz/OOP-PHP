<?php
require_once 'classes/Book.php';
require_once 'classes/User.php';
require_once 'classes/Student.php';
require_once 'classes/Teacher.php';
require_once 'classes/Library.php';

$library = new Library();

$book1 = new Book(1,"Book 1","Author 1",true);
$book2 = new Book(2,"Book 2","Author 2",false);
$book3 = new Book(3,"Book 3","Author 3",true);

$student = new Student(1,"Student 1","A");

$teacher = new Teacher(1,"Teacher 1","Maths");


$library->addBook($book1);
$library->addBook($book2);
$library->addBook($book3);

$library->addUser($student);
$library->addUser($teacher);

$library->showBooks();

$library->borrowBook(1);
$library->borrowBook(2);
$library->borrowBook(3);

$library->returnBook(1);
$library->returnBook(2);
$library->returnBook(3);

$library->showUsers();

echo Library::$bookCount;
?>