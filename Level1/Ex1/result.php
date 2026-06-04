<?php
declare(strict_types=1);

class Result{
    private string $medal;
    private Athlete $athlete;
    private Event $event;
    

    public function __construct(Athlete $athlete, Event $event, string $medal){

        $this->medal = $medal;
        $this->athlete = $athlete;
        $this->event = $event;
        
    }

    public function getMedal (): string {
        return $this->medal;
    }
    public function getAthlete(): Athlete {
        return $this->athlete;
    }
    public function getEvent(): Event {
        return $this->event;
    }

}


?>