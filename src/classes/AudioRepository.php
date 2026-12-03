<?php

namespace iutnc\deefy;


use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AudioTrack;

class AudioRepository
{
    private \PDO $pdo;
    private static ?AudioRepository $instance = null;
    private static array $config = [ ];

    private function __construct(array $conf) {
        $this->pdo = new \PDO($conf['dsn'], $conf['user'], $conf['pass'],[\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
    }

    public static function getInstance(){
        if (is_null(self::$instance)) {
            self::$instance = new AudioRepository(self::$config);
        }
        return self::$instance;
    }

    public static function setConfig(string $file) {
        $conf = parse_ini_file('../../'.$file);
        if ($conf === false) {
            throw new \Exception("Error reading configuration file");
        }
        self::$config = [ 'dsn'=> $conf['driver']
    . ':host=' . $conf['host']
    . ';dbname=' . $conf['database']
    . ';charset=utf8','user'=> $conf['username'],'pass'=> $conf['password'] ];
    }


    public function donnerAllPlaylist():array{
        $query="SELECT id from playlist";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $rep=$stmt->fetchAll();
        if ($rep===false){
            return [];
        }
        $ans=[];
        foreach ($rep as $elt){
            $ans[]=$this->donnerPlaylist($elt[0]);
        }
        return $ans;
    }

    public function donnerPlaylist(int $id):Playlist{
        $query = "SELECT * FROM playlist WHERE id=:id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $rep=$stmt->fetch();
        if ($rep===false) {
            return new Playlist("",0,[]);
        }
        $p=new Playlist($rep[1],$rep[0],[]);
        $query= "SELECT titre,genre,audio,duree FROM piste WHERE id_playlist=:id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $re=$stmt->fetchAll();

        $ans=[];
        foreach ($re as $elt){
                $a=new AudioTrack($elt[0],$elt[2]);
                $a->setGenre($elt[1]);
                $a->setDuree($elt[3]);
                $ans[]=$a;
            }

        $p->add_tracks($ans);
        
        return $p;
    }


    public function creerPlaylist(string $nom):int{
        $query="INSERT INTO playlist (nom) VALUES (:nom)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['nom' => $nom]);
        $query="SELECT MAX(ID) FROM playlist";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $rep=$stmt->fetch();
        return $rep[0];
    }

    public function ajouterPiste(string $titre,?string $genre,int $duree,string $audio,?string $album,?int $annee,?int $numero,string $artiste,int $idPlaylist): void {

        $query = "INSERT INTO piste (titre, genre, duree, audio, album, annee, numero, artiste, id_playlist) VALUES (:titre, :genre, :duree, :audio, :album, :annee, :numero, :artiste, :id_playlist)";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['titre' => $titre,'genre' => $genre,'duree' => $duree,'audio' => $audio,'album' => $album,'annee' => $annee,'numero' => $numero,'artiste' => $artiste,'id_playlist' => $idPlaylist]);
    }
}