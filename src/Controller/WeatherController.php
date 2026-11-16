<?php

namespace App\Controller;

use App\Entity\Location;
use App\Service\WeatherUtil;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/weather/{country}/{name}', name: 'app_weather_cac')]
    public function cityByCountryAndName(
        string $country,
        string $name,
        WeatherUtil $util
    ): Response
    {
        $resp = $util->getWeatherForCountryAndCity($country, $name);
        $location = $resp['location'] ?? null;
        $forecast = $resp['forecast'] ?? [];


        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'forecast' => $forecast,
        ]);
    }

    #[Route('/weather/{id}', name: 'app_weather_id')]
    public function cityById(
        #[MapEntity(mapping: ['id' => 'id'])]
        Location $location,
        WeatherUtil $util
    ): Response
    {
        $forecast = $util->getWeatherForLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'forecast' => $forecast,
        ]);
    }

}
