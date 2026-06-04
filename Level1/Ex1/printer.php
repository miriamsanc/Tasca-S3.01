<?php
declare(strict_types=1);

class Printer {

    public function print(Olympics $olympics): void {
        echo "Olympic Games Results:\n";

        foreach ($olympics->getResults() as $result) {
            $event = $result->getEvent();
            $athlete = $result->getAthlete();

            echo "Event: " . $event->getEvent() . " on" . $event->getDate() . "\n";
            echo "- " . $athlete->getName() . " from " . $athlete->getCountry() . " won " . $result->getMedal() . "\n";
        }
    }
}


?>