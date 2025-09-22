<?php

require_once "database.php";

class Book {
    public $id ="";
    public $title ="";
    public $author ="";
    public $genre ="";
    public $publication_year ="";

    protected $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function addBook(){
        $sql ="INSERT INTO book (title, author, genre, publication_year) 
               VALUES (:title, :author, :genre, :publication_year)";
        $query  = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":publication_year", $this->publication_year);
        
        return $query->execute();
    }

    public function viewBook(){
        $sql ="SELECT * FROM book ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);

        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }


    public function searchBook($keyword) {
        $sql = "SELECT * FROM book 
                WHERE title LIKE :keyword 
                   OR author LIKE :keyword 
                   OR genre LIKE :keyword 
                   OR publication_year LIKE :keyword
                ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);
        $like = "%$keyword%";
        $query->bindParam(":keyword", $like, PDO::PARAM_STR);
        $query->execute();
        return $query->fetchAll();
    }
}
