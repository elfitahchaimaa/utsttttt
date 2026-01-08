<?php
require_once __DIR__ . '/../Entities/Author.php';
require_once __DIR__ . '/../Entities/Book.php';
require_once __DIR__ . '/../Repositories/BookRepository.php';



class LibraryService
{
    private BookRepository $repo;

    public function __construct()
    {
        $this->repo = new BookRepository();
    }

    
    public function add(Book $book):void{
            return $this->repo->add($book);
    }

    public function findAll(){

    }
    public function findByTitle(){


    }

  
}
?>