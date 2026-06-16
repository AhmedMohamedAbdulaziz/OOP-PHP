<?php

class Library
{
    private $books = [];
    private $users = [];

    public static $bookCount = 0;

    // Add Book
    public function addBook($book)
    {
        $this->books[] = $book;
        self::$bookCount++;

        echo "Book Added Successfully <br>";
    }

    // Remove Book
    public function removeBook($id)
    {
        foreach ($this->books as $key => $book)
        {
            if ($book->getId() == $id)
            {
                unset($this->books[$key]);

                self::$bookCount--;

                echo "Book Removed Successfully <br>";
                return;
            }
        }

        echo "Book Not Found <br>";
    }

    // Show All Books
    public function showBooks()
    {
        if (empty($this->books))
        {
            echo "No Books Found <br>";
            return;
        }

        foreach ($this->books as $book)
        {
            $book->displayInfo();
            echo "<hr>";
        }
    }

    // Search Book
    public function searchBookByTitle($title)
    {
        foreach ($this->books as $book)
        {
            if (strtolower($book->getTitle()) == strtolower($title))
            {
                return $book;
            }
        }

        return null;
    }

    // Add User
    public function addUser($user)
    {
        $this->users[] = $user;

        echo "User Added Successfully <br>";
    }

    // Show Users
    public function showUsers()
    {
        if (empty($this->users))
        {
            echo "No Users Found <br>";
            return;
        }

        foreach ($this->users as $user)
        {
            $user->displayInfo();
            echo "<hr>";
        }
    }

    // Borrow Book
    public function borrowBook($id)
    {
        foreach ($this->books as $book)
        {
            if ($book->getId() == $id)
            {
                if ($book->getIsAvailable())
                {
                    $book->setIsAvailable(false);

                    echo "Book Borrowed Successfully <br>";
                }
                else
                {
                    echo "Book Already Borrowed <br>";
                }

                return;
            }
        }

        echo "Book Not Found <br>";
    }

    // Return Book
    public function returnBook($id)
    {
        foreach ($this->books as $book)
        {
            if ($book->getId() == $id)
            {
                if (!$book->getIsAvailable())
                {
                    $book->setIsAvailable(true);

                    echo "Book Returned Successfully <br>";
                }
                else
                {
                    echo "Book Is Already Available <br>";
                }

                return;
            }
        }

        echo "Book Not Found <br>";
    }
}