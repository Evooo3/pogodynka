<?php

namespace App\Tests\Entity;

use App\Entity\Forecast;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ForecastTest extends TestCase
{

    public static function dataGetFarenheit(): array
    {
        return [
            [0, 32],
            [100, 212],
            [-100, -148],
            [0.5, 32.9],
            [-0.5, 31.1],
            [37, 98.6],
            [37.5, 99.5],
            [-37.5, -35.5],
            [1, 33.8],
            [-1, 30.2],
        ];
    }

    #[DataProvider('dataGetFarenheit')]
    public function testGetFarenheit(float $celsius, float $fahrenheit): void
    {
        $forecast = new Forecast();

        $forecast->setTemperature($celsius);
        $this->assertEquals($fahrenheit, $forecast->getFarenheit());

    }


}
