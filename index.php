<?php

require_once __DIR__ . '/autoload.php';

use Object\Human\Student;
use Object\Technics\Transport\Car;
use Object\Technics\TV;

// ========== STUDENT ==========
$student = new Student(20, 'Аркадий', 'Иванов');

echo "<h2>Студент</h2>";
echo $student->getFullName() . " - " . $student->getAge() . " лет<br>";
echo "Количество студентов: " . Student::getCount() . "<br>";

$student->startStudying();
$student->study(2);
echo "Часов учёбы: " . $student->getHours() . "<br>";
echo $student->getStatus();

// ========== CAR ==========
$car = new Car('Toyota', 'Camry', 0, 50);

echo "<h2>Машина</h2>";
echo $car->getBrand() . " " . $car->getModel() . "<br>";
echo "Топливо: " . $car->getFuel() . " л<br>";
echo "Количество машин: " . Car::getCount() . "<br>";

$car->startEngine();
$car->drive(60);
echo "Скорость: " . $car->getSpeed() . " км/ч<br>";
echo "Топливо после поездки: " . $car->getFuel() . " л<br>";

$car->brake();
echo "После торможения: " . $car->getSpeed() . " км/ч<br>";

$car->refuel(20);
echo "После заправки: " . $car->getFuel() . " л<br>";

$car->stopEngine();

// ========== TV ==========
$tv = new TV('Samsung', 55, 1, 20);

echo "<h2>Телевизор</h2>";
echo $tv->getBrand() . ", диагональ " . $tv->getDiagonal() . "\"<br>";
echo "Канал: " . $tv->getChannel() . ", громкость: " . $tv->getVolume() . "<br>";
echo "Количество телевизоров: " . TV::getCount() . "<br>";

$tv->turnOn();
$tv->switchChannel(5);
echo "Новый канал: " . $tv->getChannel() . "<br>";

$tv->increaseVolume();
$tv->increaseVolume();
echo "Громкость: " . $tv->getVolume() . "<br>";

$tv->decreaseVolume();
echo "После уменьшения: " . $tv->getVolume() . "<br>";

$tv->turnOff();
