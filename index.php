<!doctype html>
<html lang="nl">

<head>
    <title>Prikbord</title>
    <?php require_once 'head.php'; ?>
</head>

<body>

    <?php require_once 'header.php'; ?>
    <?php require_once 'backend/conn.php';
    $query = "SELECT * FROM berichten";
    $statement = $conn->prepare($query);
    $statement->execute();
    $messages = $statement->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container home">

        <p>Berichten:</p>

        <?php
        require_once 'backend/conn.php';
        $query = "SELECT * FROM berichten";
        $statement = $conn->prepare($query);
        $statement->execute();
        $berichten = $statement->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <ul>
            <?php foreach ($messages as $message): ?>
                <tr>
                    <td><?php echo $message['title']?></td>
                    <td><?php echo $message['content']?></td>
                    <td><?php echo $message['author']?></td>
                    <a href="berichten/edit.php?id=<?php echo $message['id']; ?>">Edit</a>
                </tr>
            <?php endforeach ?>
        </ul>

    </div>

</body>

</html>