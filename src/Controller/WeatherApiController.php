<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    public function __construct(
        private WeatherUtil $weatherUtil
    ) {}

    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $city,
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter] bool $twig = false,
    ): Response
    {
        $res = $this->weatherUtil->getWeatherForCountryAndCity($country, $city);
        $measurements = $res['forecast'];

        if ($format === 'csv')
        {
            if ($twig) {
                return $this->render('weather_api/index.csv.twig', [
                    'city' => $city,
                    'country' => $country,
                    'measurements' => $measurements,
                ]);
            }
            $csv = "country,city,date,celsius,farenheit,wind_speed,humidity,pressure\n";
            foreach ($measurements as $m) {
                $csv .= sprintf(
                    "%s,%s,%s,%s,%s,%s,%s,%s\n",
                    $country,
                    $city,
                    $m->getDate()->format('Y-m-d'),
                    $m->getTemperature(),
                    $m->getFarenheit(),
                    $m->getWindSpeed(),
                    $m->getHumidity(),
                    $m->getPressure()
                );
            }
            return new Response($csv, 200, [
                'Content-Type' => 'text/plain',
            ]);
        }

        if ($twig) {
            return $this->render('weather_api/index.json.twig', [
                'city' => $city,
                'country' => $country,
                'measurements' => $measurements,
            ]);
        }
        return $this->json([
            'country' => $country,
            'city' => $city,
            'measurements' => array_map(fn(Forecast $m) => [
                'date' => $m->getDate()->format('Y-m-d'),
                'celsius' => $m->getTemperature(),
                'farenheit' => $m->getFarenheit(),
                'wind_speed' => $m->getWindSpeed(),
                'humidity' => $m->getHumidity(),
                'pressure' => $m->getPressure()
            ], $measurements),
        ]);
    }
}
