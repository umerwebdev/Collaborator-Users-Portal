<?php
include_once '../includes/dbh.inc.php';

if (isset($_GET['targetValue'])) {
    $targetValue = htmlspecialchars($_GET['targetValue']);

    $query = "SELECT * FROM site_users 
              WHERE role = :role 
              OR role LIKE :role_start 
              OR role LIKE :role_end 
              OR role LIKE :role_anywhere";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':role' => $targetValue,
        ':role_start' => $targetValue . '%',
        ':role_end' => '%' . $targetValue,
        ':role_anywhere' => '%' . $targetValue . '%'
    ]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
        echo '<ul class="collection">';
        foreach ($results as $result) {
            echo '<li class="dynamic-search-results">';
            echo '<p>' . htmlspecialchars($result['username']) . '</p>';
            echo '<p>' . htmlspecialchars($result['email']) . '</p>';
            echo '<p>' . htmlspecialchars($result['role']) . '</p>';
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No Data Found</p>';
    }
} else {
    echo '<p>Bad Request</p>';
}
?>
