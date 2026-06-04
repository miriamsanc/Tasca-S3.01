<?php
declare(strict_types=1);
require_once 'athlete.php';
require_once 'event.php';
require_once 'result.php';

class Olympics{

    private array $olympicsResults = [];

    public function addResult(Result $result){
        $this->olympicsResults [] = $result;

    }

    public function getResults(): array {
        return $this->olympicsResults;
    }
   

}

?>