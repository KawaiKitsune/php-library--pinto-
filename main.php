<?php
//Recursive Library Display

$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];

// Book Details
$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Sherlock Holmes" => ["author" => "Arthur Conan Doyle", "year" => 1892, "genre" => "Mystery"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Thriller"],
    "A Brief History of Time" => ["author" => "Stephen Hawking", "year" => 1988, "genre" => "Science"],
    "The Selfish Gene" => ["author" => "Richard Dawkins", "year" => 1976, "genre" => "Science"],
    "Steve Jobs" => ["author" => "Walter Isaacson", "year" => 2011, "genre" => "Biography"],
    "Becoming" => ["author" => "Michelle Obama", "year" => 2018, "genre" => "Biography"]
];

// display clickable books
function displayLibrary($library, $indent = 0) {
    foreach ($library as $key => $value) {
        if (is_numeric($key)) {
            // clickable link 
            $book = urlencode($value);
            echo str_repeat("&nbsp;&nbsp;&nbsp;", $indent) . "<a href='?book=$book'>$value</a><br>";
        } else {
            echo str_repeat("&nbsp;&nbsp;&nbsp;", $indent) . "<strong>$key</strong><br>";
            if (is_array($value)) {
                displayLibrary($value, $indent + 1);
            }
        }
    }
}

// display book info from hash table
function showBookInfo($title, $bookInfo) {
    if (isset($bookInfo[$title])) {
        $info = $bookInfo[$title];
        echo "<h3>Book Details</h3>";
        echo "<b>Title:</b> $title<br>";
        echo "<b>Author:</b> {$info['author']}<br>";
        echo "<b>Year:</b> {$info['year']}<br>";
        echo "<b>Genre:</b> {$info['genre']}<br>";
    } else {
        echo "<p>Book not found.</p>";
    }
}

// Alphabetical Order
class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

class BinarySearchTree {
    public $root;
    public function __construct() { $this->root = null; }

    public function insert($data) { $this->root = $this->_insertRec($this->root, $data); }
    private function _insertRec($node, $data) {
        if ($node === null) return new Node($data);
        if ($data < $node->data) $node->left = $this->_insertRec($node->left, $data);
        elseif ($data > $node->data) $node->right = $this->_insertRec($node->right, $data);
        return $node;
    }

    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "<br>";
            $this->inorderTraversal($node->right);
        }
    }
}

// insert all books
$bst = new BinarySearchTree();
foreach (array_keys($bookInfo) as $title) {
    $bst->insert($title);
}

// html

?>
<!DOCTYPE html>
<html>
<head>
    <title>Digital Library Organizer</title>
</head>

<body>
    <h2>Digital Library Organizer</h2>

    <h3>Categories</h3>
    <?php displayLibrary($library); ?>

    <hr>

    <?php

        if (isset($_GET['book'])) {
            $selectedBook = urldecode($_GET['book']);
            showBookInfo($selectedBook, $bookInfo);
        }
    ?>

    <hr>

    <h3>Books (Alphabetical Order)</h3>

    <?php 
        $bst->inorderTraversal($bst->root); 
    ?>

</body>
</html>
