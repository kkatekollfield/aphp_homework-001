<?php

namespace Object\Technics\Transport;

class Car
{
    private $brand = '';    
    private $model = '';
    private $speed = 0;
    private $fuel = 0;
    private $isStarted = false;
    private static $count = 0;
    const MAX_SPEED = 200;

    /**
     * Car constructor.
     * @param string $brand
     * @param string $model
     * @param int $speed
     * @param int $fuel
     * @param bool $isStarted
     */

    public function __construct(string $brand, string $model, int $speed, int $fuel, bool $isStarted = false)
    {
        $this->setBrand($brand);
        $this->setModel($model);
        $this->setSpeed($speed);
        $this->setFuel($fuel);
        $this->setStarted($isStarted);
        self::$count++;
    }

    /**
     * @param string $brand
     */

    public function setBrand(string $brand): void
    {
        if (trim($brand) !== '') {
            $this->brand = $brand;
        }
    }

    /**
     * @return string
     */
    public function getBrand(): string
    {
        return $this->brand;
    }

    /**
     * @param string $model
     */

    public function setModel(string $model): void
    {
        if (trim($model) !== '') {
            $this->model = $model;
        }
    }

    /**
     * @return string
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * @param int $speed
     */
    public function setSpeed(int $speed): void
    {
        if ($speed >= 0 && $speed <= self::MAX_SPEED) {
            $this->speed = $speed;
        }
    }

    /**
     * @return int
     */
    public function getSpeed(): int
    {
        return $this->speed;
    }

    /**
     * @param int $fuel
     */
    public function setFuel(int $fuel): void
    {
        if ($fuel >= 0) {
            $this->fuel = $fuel;
        }
    }

    /**
     * @return int
     */
    public function getFuel(): int
    {
        return $this->fuel;
    }

    /**
     * @param bool $isStarted
     */
    public function setStarted(bool $isStarted): void
    {
        $this->isStarted = $isStarted;
    }

    /**
     * @return bool
     */
    public function isStarted(): bool
    {
        return $this->isStarted;
    }

    /**
     * @return int
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * @param int $speed
     * @return void
     */

    public function drive(int $speed): void
    {
        $fuelNeeded = ceil($speed / 10);
        if($this->isStarted() && $this->fuel >= $fuelNeeded && ($speed >= 0 && $speed <= self::MAX_SPEED)) {
            $this->speed = $speed;
            $this->fuel -= $fuelNeeded;

            if ($this->fuel == 0) {
                $this->speed = 0;
            }
        } else {
            $this->speed = 0;
        }
    }

    /**
     * @return void
     */

    public function brake(): void
    {
        if($this->speed > 0) {
            $this->speed = 0;
            echo "Машина остановлена.<br>";
        } else {
            echo "Машина уже стоит.<br>";
        }

    }

    /**
     * @return void
     */

    public function startEngine(): void
    {
        if (!$this->isStarted()) {
            $this->setStarted(true);
            echo "Машина заведена.<br>";
        } else {
            echo "Машина уже заведена.<br>";
        }
    }

    /**
     * @return void
     */

    public function stopEngine(): void
    {
        if ($this->isStarted()) {
            $this->setStarted(false);
            echo "Машина заглушена.<br>";
        } else {
            echo "Машина уже заглушена.<br>";
        }

        $this->speed = 0;
    }

    /**
     * @param int $liters
     * @return void
     */
    public function refuel(int $liters): void
    {
        if($liters > 0) {
            $this->fuel += $liters;
        }
    }
}
