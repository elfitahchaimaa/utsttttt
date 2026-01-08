<?php  

class Book {

    private int $id;
    private string $title;
    private Author $author;
    private float $price;
    private int $stock;



public function __construct(int $id,string $title,Author $author,float $price,int $stock){

    $this->id=$id;
    $this->title=$title;
    $this->author=$author;
    $this->price=$price;
    $this->stock=$stock;


}


public function getId():int{
    return $this->id;
}

public function getTitle():string{

    return $this->title;
}

public function getAuthor():Author{

    return $this->author;
}

public function getPrice():float{

    return $this->price;
}

public function getStock():int{
    return $this->stock;
}
}
?>