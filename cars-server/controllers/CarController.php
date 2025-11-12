<?php
include("../models/Car.php");
include("../connection/connection.php");
include("../services/ResponseService.php");

function getCars(){
    global $connection;

    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $car = Car::find($connection, $id);

        if ($car) {
            echo ResponseService::response(200, $car->toArray());
        } else {
            echo ResponseService::response(404, ["message" => "Car not found"]);
        }
        return;
    } else {
        $cars = Car::findAll($connection);

        $i = 0;
        $carArray = [];
        
        while ($i < count($cars)) {
            $carArray[] = $cars[$i]->toArray();
            $i++;
        }
        
        echo ResponseService::response(200, $carArray);
    }
}

getCars();

function createCar($connection, $name, $year, $color) {
    $sql = sprintf(
    "INSERT INTO cars (name, year, color) VALUES ('%s', '%s', '%s')",
    $name,
    $year,
    $color
    );
    
    if (mysqli_query($connection, $sql)) {
    echo ResponseService::response(201, ["message" => "Car created successfully"]);
    } else {
    echo ResponseService::response(500, ["message" => "Failed to create car"]);
    }
    }

createCar($connection,"test","2000","green");


function updateCar($connection, $id, $name, $year, $color) {
    $sql = sprintf(
    "UPDATE cars SET name='%s', year='%s', color='%s' WHERE id=%d",
    $name,
    $year,
    $color,
    $id
    );
    if (mysqli_query($connection, $sql)) {
        echo ResponseService::response(201, ["message" => "Car updated successfully"]);
        } else {
        echo ResponseService::response(500, ["message" => "Failed to update car"]);
        }
}
updateCar($connection,5,"test","2000","yellow");

function deleteCar($connection, $id) {
    $sql = sprintf("DELETE FROM cars WHERE id=%d", $id);
    
    if (mysqli_query($connection, $sql)) {
    echo ResponseService::response(200, ["message" => "Car deleted successfully"]);
    } else {
    echo ResponseService::response(500, ["message" => "Failed to delete car"]);
    }
    }
    
deleteCar($connection,3);
?>
