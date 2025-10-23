<?php 
require "config.php"; ?> 

<?php
    class app {
        public $host = host;
        public $db_name = db_name;
        public $username = username;
        public $password = password;

        public $link;

        // create constructor

        public function __construct() {
            $this -> connect();
            
      }

      public function connect() {
      $this->link = new pdo("mysql:host=".$this->host.";db_name=".$this->db_name."",$this->username, $this-> password);
      if($this->link) {
    echo "db connection is good";
        };
        }

    
        //select all

        public function selectAll($query) {
    try {
        $stmt = $this->link->query($query);
        $allRows = $stmt->fetchAll(PDO::FETCH_OBJ);

        if ($allRows) {
            return $allRows;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        echo "Query failed: " . $e->getMessage();
        return false;
    }
}

 public function selectOne($query) {
    try {
        // Execute the query
        $stmt = $this->link->query($query);

        // Fetch just one row as an object
        $oneRow = $stmt->fetch(PDO::FETCH_OBJ);

        if ($oneRow) {
            return $oneRow;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        echo "Query failed: " . $e->getMessage();
        return false;
    }
}

    public function insert($query, $array,$path){ 
        if($this->Validate($array) == "array is empty"){
            echo "<script>alart('one or more inputs are empty'</scripts>":
        } else{
            $insert_record = $this -> link -> prepare($query)
            $insert_record -> execute($array);

            header("location: ".$path."")
        }

    public function update($query, $array,$path){ 
        if($this->Validate($array) == "array is empty"){
            echo "<script>alart('one or more inputs are empty'</scripts>":
        } else{
            $update_record = $this -> link -> prepare($query)
            $update_record -> execute($array);

            header("location: ".$path."")
        }
    }

    public function validate($array)
        if(in_array("",$array)){
            echo "array is empty";
        }
}

    



$obj = new app;
?>
