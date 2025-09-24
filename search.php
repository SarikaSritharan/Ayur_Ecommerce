<?php
include 'config/db.php';

if(isset($_POST['query'])){
    $search = $_POST['query'];

    $stmt = $conn->prepare("SELECT name FROM products WHERE name LIKE CONCAT('%', ?, '%') LIMIT 5");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo '<a href="#" class="list-group-item list-group-item-action search-item">'.$row['name'].'</a>';
        }
    } else {
        echo '<a href="#" class="list-group-item list-group-item-action disabled">No results</a>';
    }
}
?>
