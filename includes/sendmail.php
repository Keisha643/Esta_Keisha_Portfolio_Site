<?php

include("connect.php");

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

if(
    empty($name) ||
    empty($email) ||
    empty($message)
){

    header(
        "Location: ../contact.php?error=1"
    );

    exit();
}

if(
    !filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )
){

    header(
        "Location: ../contact.php?error=1"
    );

    exit();
}

$sql =
"INSERT INTO contact_messages
(
    name,
    email,
    subject,
    message
)

VALUES
(
    '$name',
    '$email',
    '$subject',
    '$message'
)";

mysqli_query($conn, $sql);

header(
    "Location: ../contact.php?success=1"
);

exit();