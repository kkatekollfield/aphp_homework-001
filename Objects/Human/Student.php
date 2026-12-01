<?php

class Student
{
    private $age = 0;
    private $name = '';
    private $surname = '';
    private $studying = false;
    private $hours = 0;
    private static $count = 0;
    const MAX_AGE = 100;

    /**
     * Student constructor.
     * @param int $age
     * @param string $name
     * @param string $surname
     * @param bool $studying
     */
    public function __construct(int $age, string $name, string $surname, bool $studying = false)
    {
        $this->setAge($age);
        $this->setName($name);
        $this->setSurname($surname);
        $this->setStudying($studying);
        self::$count++;
    }

    /**
     * @param int $age
     */
    public function setAge(int $age): void
    {
        if ($age > 0 && $age <= self::MAX_AGE) {
            $this->age = $age;
        }
    }

    /**
     * @return int
     */
    public function getAge(): int
    {
        return $this->age;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        if (trim($name) !== '') {
            $this->name = $name;
        }
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $surname
     */
    public function setSurname(string $surname): void
    {
        if (trim($surname) !== '') {
            $this->surname = $surname;
        }
    }

    /**
     * @return string
     */
    public function getSurname(): string
    {
        return $this->surname;
    }

    /**
     * @return string
     */
    public function getFullName(): string
    {
        return trim($this->name . ' ' . $this->surname);
    }

    /**
     * @param bool $studying
     */
    public function setStudying(bool $studying): void
    {
        $this->studying = $studying;
    }

    /**
     * @return bool
     */
    public function isStudying(): bool
    {
        return $this->studying;
    }

    public function startStudying(): void
    {
        $this->setStudying(true);
    }

    /**
     * @return void
     */
    public function stopStudying(): void
    {
        $this->setStudying(false);
    }

    /**
     * @return void
     */
    public function study(int $hours = 1): void
    {
        if ($this->studying) {
            $this->hours += $hours;
        }
    }

    public function getStatus(): string
    {
        return $this->getFullName() . " " . ($this->studying ? "учится" : "не учится") . ".<br>";
    }

    /**
     * @return int
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * @return int
     */

    public function getHours(): int
    {
        return $this->hours;
    }
}

$student = new Student(20, 'Аркадий', 'Иванов');
echo $student->getFullName()." - " . $student->getAge() . " лет<br>";
echo "Количество студентов: " . Student::getCount();
$student->startStudying();
$student->study();
echo "Количество часов обучения: " . $student->getHours() . "<br>";
echo $student->getStatus();
