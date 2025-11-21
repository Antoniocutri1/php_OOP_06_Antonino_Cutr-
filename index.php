<?php

require_once('class.php');

class Post{
    public $title;
    public $category;
    public $tag;

    public function __construct($title,Category $category, $tag)
    {
        $this->title = $title;
        $this->category = $category;
        $this->tag = $tag; 
    }

    public function getTitle() {
        return $this->title;
    }
    public function getCategory() {
        return $this->category->getMyCategory();
    }
    public function getTag() {
        return $this->tag;
    }
}

$sport = new Post("Titolo", new Sport, "1");
$gossip = new Post("Titolo", new Gossip, "2");
$storia = new Post("Titolo", new Storia, "3");
$attualità = new Post("Titolo", new Attualità, "4");

echo ($sport->getCategory());
echo ($gossip->getCategory());
echo ($storia->getCategory());
echo ($attualità->getCategory());