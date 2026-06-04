<?php
require_once 'athlete.php';
require_once 'event.php';
require_once 'result.php';
require_once 'Olympics.php';
require_once 'printer.php';

$athlete1 = new Athlete("Usain Bolt", "Jamaica"); 
$athlete2 = new Athlete("Michael Phelps", "USA"); 

$event1 = new Event("100m Sprint", "2024-08-01");
$event2 = new Event("Swimming", "2024-08-02");

$result1 = new Result($athlete1, $event1, "gold");
$result2 = new Result($athlete2, $event2, "gold");

$olympics1 = new Olympics([]);
$olympics1->addResult($result1);
$olympics1->addResult($result2);

$print = new printer();
$print->print($olympics1);



?>