<?php
session_start();
include("connection.php");


$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['login-role'] ?? '';

if (empty($username) || empty($password) || empty($role)){
    header("Location: login.html?error=empty_fields");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM user WHERE Username = ? AND Role = ?");
$stmt -> bind_param("ss", $username, $role);
$stmt -> execute();
$result = $stmt->get_result();

if ($result->num_rows===1){
    $user = $result->fetch_assoc();

        if (password_verify($password, $user['Password'])){
            $_SESSION['userID'] = $user['Uid'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['email'] = $user['Email'];
            $_SESSION['role'] = $user['Role'];
        

        switch ($user['Role']){
            case 'admin':
                header("Location: AdminPages/admin_dashboard.html");
                break;
            case 'therapist':
                header("Location: TherapistPages/therapist_dashboard.php");
                break;
            case 'user':
                header("Location: index.php");
                break;
            default:
                echo "Invalid role";
                exit();
            }
        exit();
        }  else {
        header("Location: login.html?error=incorrect_password");
        exit();
        } 
    } else {
        header("Location: login.html?error=user_not_found");
        exit();
    }


$stmt->close();
$conn->close();