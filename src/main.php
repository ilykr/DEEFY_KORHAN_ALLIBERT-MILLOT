<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

use iutnc\deefy\loader\Psr4ClassLoader;
use iutnc\deefy\dispatcher\Dispatcher;
use iutnc\deefy\audio\lists\Album;
use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\audio\render\AlbumTrackRenderer;
use iutnc\deefy\audio\render\PodcastTrackRenderer;
use iutnc\deefy\audio\render\AudioListRenderer;
use iutnc\deefy\exception\InvalidPropertyNameException;
use iutnc\deefy\exception\InvalidPropertyValueException;

require_once("classes/loader/Psr4ClassLoader.php");
$loader=new Psr4ClassLoader('iutnc\\deefy',__DIR__ . '/classes');
$loader->register();

// créer des pistes avec le constructeur
$piste1 = new AlbumTrack("titre1", "album1", 11, "chemin1");
$piste2 = new AlbumTrack("titre2", "album2",22, "chemin2");

try {
    // afficher le titre de la piste1 de différentes manières
    echo $piste1->titre . "<br>";
    print $piste1->titre . "<br>";
    printf($piste1->titre . "<br><br>");
} catch (InvalidPropertyNameException $e) {
    echo $e->getMessage() . "<br>";
}

try {
    $piste1->setDuree(120);
} catch (InvalidPropertyValueException $e) {
    echo $e->getMessage() . "<br>";
}

// afficher la piste 1 de différentes manières
echo $piste1->__toString() . "<br>";
echo $piste1 . "<br><br>";

print_r($piste1);
var_dump($piste1);
echo "<br>";

// créer une piste a render
$piste3 = new AlbumTrack("titre3", "album3", 33, "chemin3");
$rendered = new AlbumTrackRenderer($piste3);
print $rendered->render(2) . "<br>";

// créer un podcast a render
$podcast1 = new PodcastTrack("podcast1", "chemin1");
$rendered2 = new PodcastTrackRenderer($podcast1);
print $rendered2->render(1) . "<br>";

// crer une playlist a render
$list = new Playlist("liste");
$list->add_track($piste1);
$list->add_track($piste2);
$list->add_track($piste3);
$rendered3 = new AudioListRenderer($list);
print $rendered3->render(1) . "<br>";

// creer un album a render
$pistes = [$piste1, $piste2, $piste3];
$list2 = new Album("album", $pistes);
$rendered4 = new AudioListRenderer($list2);
print $rendered4->render(1) . "<br>";
