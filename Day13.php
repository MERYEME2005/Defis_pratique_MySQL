<?php
$pdo = new PDO("mysql:host=localhost;dbname=bookstore","root","root",[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// 1) Auteurs
echo "<h3>Liste des auteurs :</h3>";
$sql = "SELECT * FROM authors";
$stmt = $pdo->prepare($sql);
$stmt->execute();
while($r = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "{$r['author_id']} - {$r['name']} - {$r['contry']}<br>";
}

// 2) Livres avec auteur
echo "<h3>Livres avec auteur :</h3>";
$sql = "SELECT b.title, a.name, a.contry
        FROM books b INNER JOIN authors a ON b.author_id=a.author_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
while($r = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "{$r['title']} - {$r['name']} - {$r['contry']}<br>";
}

// 3) Nombre livres par auteur
echo "<h3>Nombre de livres par auteur :</h3>";
$sql = "SELECT a.name, COUNT(b.author_id) AS BookCount
        FROM authors a LEFT JOIN books b ON a.author_id=b.author_id
        GROUP BY a.author_id,a.name";
$stmt = $pdo->prepare($sql);
$stmt->execute();
while($r = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "{$r['name']} - {$r['BookCount']}<br>";
}

// 4) Auteurs +1 livre
echo "<h3>Auteurs avec plus d'un livre :</h3>";
$sql = "SELECT a.name, COUNT(b.author_id) AS BookCount
        FROM authors a INNER JOIN books b ON a.author_id=b.author_id
        GROUP BY a.author_id,a.name HAVING COUNT(b.author_id)>1";
$stmt = $pdo->prepare($sql);
$stmt->execute();
while($r = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "{$r['name']} - {$r['BookCount']}<br>";
}

// 5) Livre le plus ancien
echo "<h3>Livre le plus ancien :</h3>";
$sql = "SELECT title,published_year FROM books ORDER BY published_year ASC LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$r = $stmt->fetch(PDO::FETCH_ASSOC);
echo "{$r['title']} - {$r['published_year']}<br>";

// 6) Année moyenne
echo "<h3>Année moyenne de publication :</h3>";
$sql = "SELECT AVG(published_year) AS avg_year FROM books";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$r = $stmt->fetch(PDO::FETCH_ASSOC);
echo round($r['avg_year'],2)."<br>";

// 7) Nb auteurs par pays
echo "<h3>Nombre d'auteurs par pays :</h3>";
$sql = "SELECT contry,COUNT(*) AS total FROM authors GROUP BY contry";
$stmt = $pdo->prepare($sql);
$stmt->execute();
while($r = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "{$r['contry']} - {$r['total']}<br>";
}
?>
