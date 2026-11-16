<?php

namespace App\Command;

use App\Repository\LocationRepository;
use App\Service\WeatherUtil;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'weather:country-city',
    description: 'Add a short description for your command',
)]
class WeatherCountryCityCommand{
    public function __construct(
        private WeatherUtil $weatherUtil,
        private LocationRepository $locationRepository
    ) {}
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Country Code')] string $country,
        #[Argument('City Name')] string $city,
    ): int {
        $result = $this->weatherUtil->getWeatherForCountryAndCity($country, $city);
        $location = $result['location'];
        $measurements = $result['forecast'];
        $io->writeln(sprintf('Location: %s', $location->getName()));
        $io->table(['Date', 'Temperature', 'Wind Speed', 'Humidity', 'Pressure'], array_map(fn($m) => [
            $m->getDate()->format('Y-m-d'),
            $m->getTemperature(),
            $m->getWindSpeed(),
            $m->getHumidity(),
            $m->getPressure()
        ], $measurements));

        return Command::SUCCESS;
    }
}
