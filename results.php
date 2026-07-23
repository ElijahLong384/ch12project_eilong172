<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <a href="index.php">Home</a>
</body>
</html>

<?php 
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $user_email = trim($_POST["email"]);
        $user_email = filter_var($user_email, FILTER_VALIDATE_EMAIL);
        $connection = mysqli_connect("localhost", "root", "mysql", "taus_data");
        if(!$connection){
            echo "Connection falied";
        }
        $sql_code = "SELECT first_name, last_name, email
            FROM tbl_student
            WHERE email = ?";
        
        $sql_query = mysqli_prepare($connection, $sql_code);
        mysqli_stmt_bind_param($sql_query, "s", $user_email);
        mysqli_stmt_execute($sql_query);
        $result = mysqli_stmt_get_result($sql_query);
        $student_info = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) > 0){
            echo "<div class = 'message'>";
            echo $student_info["first_name"] . " ". $student_info["last_name"]. " ". $student_info["email"]. "";
            echo "</div>";
        }
        else{
            echo "Email not found";
        }
    }
?>