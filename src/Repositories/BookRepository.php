<?php
require_once __DIR__ .'/../Core/Database.php';
require_once __DIR__ .'/../Entities/Book.php';

class BookRepository
{

    private PDO $db;

    public function __construct()
    {
        $this->db=Database::getInstance();
        $this->db->exec("             CREATE TABLE IF NOT EXISTS books (
                id INTEGER PRIMARY KEY,
                title TEXT,
                author TEXT,
                price REAL,
                stock INTEGER
            ");
        
    }

    public function add(Book $book):void{
        $stmt=$this->db->prepare("INSERT INTO books VALUES (?, ?, ?, ?, ?) ");
        $stmt->execute([null,
        $book->getTitle(),
        $book->getAuthor()->getName(),
        $book->getPrice(),
        $book->getStock()
    
    ]);
    }



    public function findAll():array{
        $result=$this->db->query("Select * From books");
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByTitle(string $title): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE title = ?");
        $stmt->execute([$title]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}





?>