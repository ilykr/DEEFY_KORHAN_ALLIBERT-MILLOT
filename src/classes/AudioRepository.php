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
        $conf = parse_ini_file('../'.$file);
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
            return new Playlist("",[],0);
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
/*
    public function ecrireTouite(string $utilisateur, string $texte, array $tags,int $idimg){
        if ($utilisateur!=='' && $texte!==''){
            $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $utilisateur]);
            $rep=$stmt->fetch();
            if ($rep===false){
                $query="INSERT INTO Utilisateur (username) VALUES (:utilisateur)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $rep=$stmt->fetch();
            }
            if ($idimg===0){
                $query="INSERT INTO Touite(iduser,texte) VALUES (:utilisateur,:texte)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $rep[0],'texte' => $texte]);
            }else{
                $query="INSERT INTO Touite(iduser,texte,idimage) VALUES (:utilisateur,:texte,:idimg)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $rep[0],'texte' => $texte,'idimg' => $idimg]);
            }
            
            // faire un insert dans touite tag en recuperant le tag avec le #
            if (count($tags)>0){
                $idto=$this->donnerIdVieux();
                foreach($tags as $tag){
                    $found=$this->chercheTag($tag);
                    if (!(count($found)>0)){
                        $this->creerTag([$tag,""]);
                        $query="SELECT MAX(id) FROM Tags";
                        $stmt = $this->pdo->prepare($query);
                        $stmt->execute();
                        $found=$stmt->fetch();
                        $found=$found[0];
                    }else{
                       $found=$found[1]; 
                    }
                    $query="INSERT INTO TouiteTags(idtouite,idtag) VALUES (:idto,:idta)";
                    $stmt = $this->pdo->prepare($query);
                    $stmt->execute(['idto' => $idto,'idta' => $found]);
                }
            }
            
        }
    }

    public function abonnerUtilisateur($utilisateur,$follow){
        if ($utilisateur!==''){
            $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $utilisateur]);
            $rep=$stmt->fetch();
            if ($rep===false){
                $query="INSERT INTO Utilisateur (username) VALUES (:utilisateur)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $rep=$stmt->fetch();
            }
            $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $follow]);
            $re=$stmt->fetch();
            $query="INSERT INTO Abonnement (iduser,idfollow) VALUES (:utilisateur,:follow)";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $rep[0],'follow' => $re[0]]);
        }
    }

    public function suivreTag($utilisateur,$tag){
        if ($utilisateur!==''){
            $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $utilisateur]);
            $rep=$stmt->fetch();
            if ($rep===false){
                $query="INSERT INTO Utilisateur (username) VALUES (:utilisateur)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $query = "SELECT id FROM Utilisateur WHERE username LIKE :utilisateur";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['utilisateur' => $utilisateur]);
                $rep=$stmt->fetch();
            }
            $query = "SELECT id FROM Tags WHERE libelle LIKE :libelle";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['libelle' => '#'.$tag]);
            $re=$stmt->fetch();
            $query="INSERT INTO AboTag (iduser,idtag) VALUES (:utilisateur,:tag)";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['utilisateur' => $rep[0],'tag' => $re[0]]);
        }
    }

    public function creerTag(array $tab){
        if (count($tab)>0){
            $found= $this->chercheTag($tab[0]);
            $libelle='#'.$tab[0];
            $desc=$tab[1];
            if (count($found)>0){
                $query="UPDATE Tags SET description=:desc WHERE libelle LIKE :libelle";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['desc' => $desc,'libelle' => $libelle]);
            }else{
                $query="INSERT INTO Tags (libelle,description) VALUES (:libelle,:desc)";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute(['desc' => $desc,'libelle' => $libelle]);
            }
        }
    }

    public function donnerTouiteUser(string $user):array{
        $query="SELECT id FROM Utilisateur WHERE username LIKE :username";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['username' => $user]);
        $rep=$stmt->fetch();
        if ($rep===false){
            return [];
        }else{
            $query="SELECT id FROM Touite WHERE iduser=:idus";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['idus'=>$rep[0]]);
            $re=$stmt->fetchAll();
            $ans=[];
            foreach ($re as $elt){
                $ans[]=$this->donnerTouite($elt[0]);
            }
            return array_reverse($ans);
        }
    }

    public function donnerTouiteTag(string $tag){
        $query="SELECT id FROM Tags WHERE libelle LIKE :libelle";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['libelle' => '#'.$tag]);
        $rep=$stmt->fetch();
        if ($rep===false){
            return [];
        }else{
            $query="SELECT idtouite FROM TouiteTags WHERE idtag=:idtag";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['idtag'=>$rep[0]]);
            $re=$stmt->fetchAll();
            $ans=[];
            foreach ($re as $elt){
                $ans[]=$this->donnerTouite($elt[0]);
            }
            return array_reverse($ans);
        }
    }

    public function chercheTag(string $tag){
        $query = "SELECT * FROM Tags WHERE libelle LIKE :libelle";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['libelle' => '#'.$tag]);
        $rep=$stmt->fetch();
        if ($rep===false){
            $rep=[];
        }
        return $rep;
    }

    public function donnerPage(string $user){
        $query="SELECT DISTINCT(Touite.ID)
                FROM Touite
                LEFT JOIN Abonnement ON Abonnement.IDFOLLOW = Touite.IDUSER 
                LEFT JOIN Utilisateur ON Utilisateur.ID = Abonnement.IDUSER
                WHERE USERNAME = :username

                UNION 

                SELECT DISTINCT(IDTOUITE)
                FROM AboTag
                LEFT JOIN TouiteTags ON TouiteTags.IDTAG = AboTag.IDTAG
                LEFT JOIN Utilisateur ON Utilisateur.ID = AboTag.IDUSER 
                WHERE USERNAME = :username
                ORDER BY ID DESC;";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['username' => $user]);
        $rep=$stmt->fetchAll();
        if ($rep===false){
            return [];
        }else{
            $ans=[];
            foreach ($rep as $elt){
                if ($elt[0] === null) { continue; } // tag suivi sans touite
                $ans[]=$this->donnerTouite($elt[0]);
            }
            return $ans;
        }
    }


    public function donnerTopFollowers(int $limite = 10): array
    {
        $query = "SELECT u.username, COUNT(a.IDUSER) AS nb
                  FROM Utilisateur u
                  LEFT JOIN Abonnement a ON a.IDFOLLOW = u.ID
                  GROUP BY u.ID, u.username
                  ORDER BY nb DESC, u.username ASC
                  LIMIT :limite";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':limite', $limite, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function actualiserImages(): void
    {
        $dossier = 'img/';

        $fichiers = scandir($dossier);

        foreach ($fichiers as $fichier) {

            if ($fichier === '.' || $fichier === '..') {
                continue;
            }

            $chemin = $dossier . $fichier;

            // nom du fichier sans extension
            $description = pathinfo($fichier, PATHINFO_FILENAME);

            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM Image WHERE chemin = :chemin"
            );
            $stmt->execute(['chemin' => $chemin]);

            if ($stmt->fetchColumn() == 0) {

                $stmt = $this->pdo->prepare(
                    "INSERT INTO Image (chemin, description)
                    VALUES (:chemin, :description)"
                );

                $stmt->execute([
                    'chemin' => $chemin,
                    'description' => $description
                ]);
            }
        }
    }

    public function chercheImages(): array {
        $query = "SELECT * FROM Image";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

*/
}