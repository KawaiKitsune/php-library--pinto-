<?php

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

    public function __construct() {
        $this->root = null;
    }

    public function insert($data) {
        $this->root = $this->_insertRec($this->root, $data);
    }

    private function _insertRec($node, $data) {
        if ($node === null) {
            return new Node($data);
        }

        if ($data < $node->data) {
            $node->left = $this->_insertRec($node->left, $data);
        } elseif ($data > $node->data) {
            $node->right = $this->_insertRec($node->right, $data);
        }

        return $node;
    }

    public function search($data) {
        return $this->_searchRec($this->root, $data);
    }

    private function _searchRec($node, $data) {
        if ($node === null) return false;
        if ($node->data === $data) return true;
        if ($data < $node->data) return $this->_searchRec($node->left, $data);
        return $this->_searchRec($node->right, $data);
    }

    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "<br>";
            $this->inorderTraversal($node->right);
        }
    }
}


$bst = new BinarySearchTree();
$books = [
    "Harry Potter",
    "The Hobbit",
    "Sherlock Holmes",
    "Gone Girl",
    "A Brief History of Time",
    "Becoming"
];

foreach ($books as $title) {
    $bst->insert($title);
}

echo "<h3> Inorder Traversal (Alphabetical):</h3>";
$bst->inorderTraversal($bst->root);

echo "<br><h3> Searching:</h3>";
echo "Searching for 'The Hobbit': " . ($bst->search("The Hobbit") ? "Found!" : "Not Found.") . "<br>";
echo "Searching for 'Inferno': " . ($bst->search("Inferno") ? "Found!" : "Not Found.") . "<br>";
?>
