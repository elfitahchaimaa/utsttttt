<?php 


class Author {
    private int $id;
    private string $name;

    public function __construct(int $id,string $name){
    if(empty($name))
    {
        throw new Exception('le nom est vide');
    }
    $this->name=$name;
}

public function getId():int{
    return $this->id;
}

public function getName():string{

    return $this->name;
}


}


?>