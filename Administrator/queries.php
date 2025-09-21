<?php
include '../config.php';
include '../db/connection.php';

if (isset($_POST['reply'])) {
    $query_id = $_POST['query_id'];
    $reply_message = $_POST['reply_message'];

    $sql = "INSERT INTO query_replies (query_id, reply_message)
     VALUES ('$query_id', '$reply_message')";

    if ($conn->query($sql) === TRUE) {
        echo "Reply added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$queries = $conn->query("SELECT * FROM queries");
$replies = $conn->query("SELECT * FROM query_replies");
$conn->close();
?>

<html>

<head>
    <meta charset="UTF-8">
    <title>Manage Queries</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: dodgerblue;
            color: white;
            font-size: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: navy;
        }
        input, textarea, button {
            padding: 10px;
            margin: 5px;
        }
        select[name="query_id"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            background-color: white;
            color: navy;
            cursor: pointer;
            outline: none;
        }


    </style>
</head>

<body>

    <h2>Manage Queries</h2>

    <h3>Submit a Reply</h3>
    <form method="POST">
        <select name="query_id" required>
            <option value="">Select Query</option>
            <?php while ($row = $queries->fetch_assoc()) { ?>
                <option value="<?= $row['id'] ?>">ID <?= $row['id'] ?> - <?= htmlspecialchars($row['subject']) ?></option>
            <?php } ?>
        </select>
        <textarea name="reply_message" placeholder="Type your reply here" required></textarea>
        <button type="submit" name="reply">Submit Reply</button>
    </form>

    <h3>Query Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
        </tr>
        <?php
        $queries->data_seek(0); // Reset pointer
        while ($row = $queries->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= ($row['name']) ?></td>
                <td><?= ($row['email']) ?></td>
                <td><?= ($row['subject']) ?></td>
                <td><?= ($row['message']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <h3>Replies</h3>
    <table>
        <tr>
            <th>Query ID</th>
            <th>Reply Message</th>
        </tr>
        <?php while ($row = $replies->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['query_id'] ?></td>
                <td><?= htmlspecialchars($row['reply_message']) ?></td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>
