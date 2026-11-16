<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Location;
use App\Entity\Forecast;
use App\Repository\LocationRepository;

class WeatherUtil
{
    public function __construct(
        private LocationRepository $locationRepository
    ) {}

    /**
     * @return Forecast[]
     */
    public function getWeatherForLocation(Location $location): array
    {
        $allForecasts = $location->getForecasts();
        $result = $allForecasts->filter(
            function (Forecast $forecast) {
                return $forecast->getDate() >= new \DateTime('now');
            }
        )->toArray();
        return $result;
    }

    /**
     * @return Forecast[]
     */
    public function getWeatherForCountryAndCity(string $countryCode, string $city, ): array
    {

        $location = $this->locationRepository->findOneBy([
            'country' => $countryCode,
            'name' => $city
        ]);

        if (!$location) {
            return [];
        }

        return [
            'location' => $location,
            'forecast' => $this->getWeatherForLocation($location)
        ];
    }
}
