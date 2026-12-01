<?php

namespace Object\Technics;

class TV
{
    private $brand = '';
    private $diagonal = 0;
    private $currentChannel = 1;
    private $volume = 0;
    private $isOn = false;
    private static $count = 0;
    const MAX_VOLUME = 100;
    const MIN_VOLUME = 0;

    /**
     * TV constructor.
     * @param string $brand
     * @param int $diagonal
     * @param int $currentChannel
     * @param int $volume
     * @param bool $isOn
     */

    public function __construct(string $brand, int $diagonal, int $currentChannel, int $volume, bool $isOn = false)
    {
        $this->setBrand($brand);
        $this->setDiagonal($diagonal);
        $this->setChannel($currentChannel);
        $this->setVolume($volume);
        $this->setStatus($isOn);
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
     * @param int $diagonal
     */
    public function setDiagonal(int $diagonal): void
    {
        if ($diagonal > 0) {
            $this->diagonal = $diagonal;
        }
    }

    /**
     * @return int
     */
    public function getDiagonal(): int
    {
        return $this->diagonal;
    }

    /**
     * @param int $currentChannel
     */
    public function setChannel(int $currentChannel): void
    {
        if ($currentChannel > 0) {
            $this->currentChannel = $currentChannel;
        }
    }

    /**
     * @return int
     */
    public function getChannel(): int
    {
        return $this->currentChannel;
    }

    /**
     * @param int $volume
     */
    public function setVolume(int $volume): void
    {
        if ($volume >= self::MIN_VOLUME && $volume <= self::MAX_VOLUME) {
            $this->volume = $volume;
        }
    }

    /**
     * @return int
     */
    public function getVolume(): int
    {
        return $this->volume;
    }

    /**
     * @param bool $isOn
     */
    public function setStatus(bool $isOn): void
    {
        $this->isOn = $isOn;
    }

    /**
     * @return bool
     */
    public function isOn(): bool
    {
        return $this->isOn;
    }

    /**
     * @return int
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * @return void
     */
    public function turnOn(): void
    {
        if (!$this->isOn()) {
            $this->setStatus(true);
            echo "Телевизор включен.<br>";
        } else {
            echo "Телевизор уже включен.<br>";
        }
    }

    /**
     * @return void
     */
    public function turnOff(): void
    {
        if ($this->isOn()) {
            $this->setStatus(false);
            echo "Телевизор выключен.<br>";
        } else {
            echo "Телевизор уже выключен.<br>";
        }
    }

    /**
     * @param int $channel
     * @return void
     */
    public function switchChannel(int $channel): void
    {
        if ($this->isOn()) {
            $this->setChannel($channel);
        } else {
            echo "Телевизор выключен.<br>";
        }
    }

    /**
     * @return void
     */

    public function increaseVolume(): void
    {
        if (!$this->isOn()) {
            echo "Телевизор выключен.<br>";
            return;
        }

        if($this->volume < self::MAX_VOLUME) {
            $this->setVolume($this->volume + 1);
            echo "+1<br>";
        } else {
            echo "Громкость на максимуме.<br>";
        }
    }

    /**
     * @return void
     */

    public function decreaseVolume(): void
    {
        if (!$this->isOn()) {
            echo "Телевизор выключен.<br>";
            return;
        }
        
        if($this->volume > self::MIN_VOLUME) {
            $this->setVolume($this->volume - 1);
            echo "-1<br>";
        } else {
            echo "Громкость на минимуме.<br>";
        }
    }
}
