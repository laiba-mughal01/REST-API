<?php

header("Content-Type: application/json");

include("db.php");

$method = $_SERVER['REQUEST_METHOD'];

switch($method)
{


    case "GET":

        if(isset($_GET['id']))
        {
            $id = $_GET['id'];

            $result = mysqli_query(
                $conn,
                "SELECT * FROM students WHERE id='$id'"
            );

            $data = mysqli_fetch_assoc($result);

            echo json_encode($data);
        }
        else
        {
            $result = mysqli_query(
                $conn,
                "SELECT * FROM students"
            );

            $data = [];

            while($row = mysqli_fetch_assoc($result))
            {
                $data[] = $row;
            }

            echo json_encode($data);
        }

    break;


    case "POST":

       $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);

        mysqli_query(
            $conn,
            "INSERT INTO students(name,email)
             VALUES('$name','$email')"
        );

        echo json_encode([
            "status" => true,
            "message" => "Record Added"
        ]);

    break;


    case "PUT":

        parse_str(
            file_get_contents("php://input"),
            $data
        );

        $id    = $_GET['id'];
       $name = $conn->real_escape_string($data['name']);
       $email = $conn->real_escape_string($data['email']);

        mysqli_query(
            $conn,
            "UPDATE students
             SET name='$name',
                 email='$email'
             WHERE id='$id'"
        );

        echo json_encode([
            "status" => true,
            "message" => "Record Updated"
        ]);

    break;


    case "DELETE":

        $id = $_GET['id'];

        mysqli_query(
            $conn,
            "DELETE FROM students
             WHERE id='$id'"
        );

        echo json_encode([
            "status" => true,
            "message" => "Record Deleted"
        ]);

    break;


    default:

        echo json_encode([
            "status" => false,
            "message" => "Invalid Method"
        ]);
}
?>