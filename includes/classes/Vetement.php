<?php
require_once(__DIR__ . '/../db_connect.php');
class Vetement 
{

   private int $idV;
   private string $nom;
   private string $typeV;
   private string $taille;
   private string $couleur;
   private float $prix;
   private string $dateAjout;
   private ?string $imageV;


   public function __construct(string $nom, string $typeV, string $taille, string $couleur,float $prix, ?string $imageV=null,int $idV=0,string $dateAjout='')
   {
      $this->setNom($nom);
      $this->setTypeV($typeV);
      $this->setTaille($taille);
      $this->setCouleur($couleur);
      $this->setPrix($prix);
      $this->setImageV($imageV);
      $this->idV=$idV;
      $this->dateAjout= $dateAjout ? : date('Y-m-d');
   }


   public function getIdV() : int 
   {
     return $this->idV;
   }
   public function getNom() : string
   {
     return $this->nom;
   }
   
   public function getTypeV() : string
   {
     return $this->typeV;
   }
   
   public function getTaille() : string
   {
     return $this->taille;
   }
   
   public function getCouleur() : string
   {
     return $this->couleur;
   }
   public function getPrix() : float
   {
     return $this->prix;
   }
   public function getDateAjout() : string
   {
     return $this->dateAjout;
   }
   public function getImageV() : ?string
   {
     return $this->imageV;
   }
   

   // setters


   public function setNom(string $nom): void 
   {
     $this->nom = $nom;
   }
   public function setCouleur(string $couleur): void 
   {
     $this->couleur = $couleur;
   }
   public function setTypeV(string $typeV): void 
   {
     $this->typeV = $typeV;
   }
   public function setTaille(string $taille): void 
   {
     $this->taille = $taille;
   }
   
   public function setPrix(string $prix): void 
   {
     $this->prix = $prix;
   }
   public function setImageV(?string $imageV): void 
   {
     $this->imageV = $imageV;
   }




   // SCRUD



   // enregister
   public function enregistrer() : bool 
   {
      $connection = connecter();
      if(!$connection)
      {
        return false;
      }

        try 
        {
           $requete = "INSERT INTO Vetement (nom,typeV, taille,couleur,prix,dateAjout,imageV)
                    VALUES (:nom, :typeV, :taille, :couleur,  :prix, :dateAjout, :imageV)";
           $stmt = $connection->prepare($requete);
           $stmt->bindValue(':nom', $this->nom);
           $stmt->bindValue(':typeV', $this->typeV);
           $stmt->bindValue(':taille', $this->taille);
           $stmt->bindValue(':couleur', $this->couleur);
           $stmt->bindValue(':prix', $this->prix);
           $stmt->bindValue(':dateAjout', $this->dateAjout);
           $stmt->bindValue(':imageV', $this->imageV);

           $reussi = $stmt->execute();
           if($reussi)
           {
             $this->idV= (int)$connection->lastInsertId();
           }
           return $reussi;
        }
        catch (PDOException $e)
        {
            echo "Erreur lors de l'enregistrement du vêtement : " . $e->getMessage();
            return false;

        }
        finally
        {
            $connection = null;
        }
   }


  public static function nettoyerAncienneIMage($ancienImage)
  {
    $cheminComplet = "../../uploads/vetements/".$ancienChemin;
    if(file_exists($cheminComplet))
    {
      unlink($cheminComplet);
    }

  }


   // modifier


   public function modifier() : bool 
   {
      $connection = connecter();
       if(!$connection)
       {
         return false;
       }

       try 
       {
           $requete =  "UPDATE Vetement
                       SET nom   =:nom,
                           typeV =:typeV,
                           taille =:taille,
                           couleur=:couleur,
                           prix= :prix,
                           imageV=:imageV
                        WHERE idV=:idV";
            $stmt= $connection->prepare($requete);
            $stmt->bindValue(':nom', $this->nom);
            $stmt->bindValue(':typeV', $this->typeV);
            $stmt->bindValue(':taille', $this->taille);
            $stmt->bindValue(':couleur', $this->couleur);
            $stmt->bindValue(':prix', $this->prix);
            $stmt->bindValue(':imageV', $this->imageV);
            $stmt->bindValue(':idV', $this->idV);
            return $stmt->execute();

            
        }
        catch(PDOEXception $e)
        {
            echo "Erreur lors de la modification du vêtement : " . $e->getMessage();
            return false; 
        }
        finally 
        {
            $connection = null;
        }
   }




   //supprimer


   public function supprimer() : bool 
   {
       $connection = connecter();
       if(!$connection)
       {
          return false;
       }

       try 
       {
            if($this->imageV && file_exists(__DIR__. '/../../'. $this->imageV))
            {
               unlink(__DIR__. '/../../'.$this->imageV);
            }

            $requete = "DELETE FROM Vetement WHERE idV= :idV";
            $stmt = $connection->prepare($requete);
            $stmt->bindValue(':idV', $this->idV, PDO::PARAM_INT);
            return $stmt->execute();
        }
        catch (PDOException $e)
        {
            echo "Erreur lors de la suppression du vêtement : " . $e->getMessage();
            return false;

        }
        finally 
        {
            $connection =null;
        }
   }







   //trouver un vetement par son IdV


   public static function trouverParId(int $idV) : ?Vetement 
   {
       $connection = connecter();
       if(!$connection)
       {
           return null;
       }
       try 
       {
          $requete = "SELECT * FROM Vetement WHERE idV = :idV";
          $stmt= $connection->prepare($requete);
          $stmt->bindValue(':idV', $idV, PDO::PARAM_INT);
          $stmt->execute();

           if($stmt->rowCount() > 0)
            {
               $res= $stmt->fetch(PDO::FETCH_OBJ);
               return new Vetement (
                $res->nom,
                $res->typeV,
                $res->taille,
                $res->couleur,
                (float)$res->prix,
                $res->imageV,
                (int)$res->idV,
                $res->dateAjout
               ); 
            }

            return null;
       }
       catch (PDOExeption $e)
       {
          echo "Erreur recherche vêtement: " . $e->getMessage();
       }
       finally 
       {
          $connection = null;
       }
   }




   // tous les vetements

   public static function tousLesVetements() : array 
   {
        $connection =connecter();
        if(!$connection)
        {
          return [];
        }
        try 
        {
            $requete = "SELECT * FROM Vetement ";
            $stmt=$connection->prepare($requete);
            $stmt->execute();


            $vetements=[];
            while($res = $stmt->fetch(PDO::FETCH_OBJ))
            {
                $vetements [] = new Vetement(
                    $res->nom,
                    $res->typeV,
                    $res->taille,
                    $res->couleur,
                    (float)$res->prix,
                    $res->imageV,
                    (int)$res->idV,
                    $res->dateAjout
                );
            }
            return $vetements;
       }
       catch (PDOException $e)
       {
          echo "Erreur liste vêtements: " . $e->getMessage();
          return [];
       }

       finally 
       {
         $connection = null;
       }
    }




    // Rechercher vetement par mot-cle
    public static function rechercher(string $motCle) : array 
{
    if(empty($motCle)) {
        return self::tousLesVetements();
    }

    $connection = connecter();
    if(!$connection) {
        return [];
    }

    try {
        $tableauMotsCles = explode(" ", $motCle);
        $conditions = [];
        $bindParams = [];

        foreach($tableauMotsCles as $mot) {
            $mot = rtrim($mot, "s");
            if(strlen($mot) > 2) {
                // Recherche seulement sur nom et typeV (2 placeholders)
                $conditions[] = "(nom LIKE ? OR typeV LIKE ?)";
                $bindParams[] = "%" . $mot . "%";
                $bindParams[] = "%" . $mot . "%";
            }
        }

        if(empty($conditions)) {
            return self::tousLesVetements();
        }
        
        $requete = "SELECT * FROM Vetement WHERE " . implode(" AND ", $conditions) . " ORDER BY nom";
        $stmt = $connection->prepare($requete);
        $stmt->execute($bindParams);
        
        $vetements = [];
        while($res = $stmt->fetch(PDO::FETCH_OBJ)) {
            $vetements[] = new Vetement(
                $res->nom,
                $res->typeV,
                $res->taille,
                $res->couleur,
                (float)$res->prix,
                $res->imageV,
                (int)$res->idV,
                $res->dateAjout
            );
        }
        return $vetements;
    }
    catch(PDOException $e) {
        error_log("Erreur recherche vêtements: " . $e->getMessage());
        return [];
    }
    finally {
        $connection = null;
    }
}









}


    
?>