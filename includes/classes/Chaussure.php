<?php
require_once(__DIR__ . '/../db_connect.php');
class Chaussure 
{
    private int $idC;
    private string $nom;
    private string $typeC;
    private int $pointure;
    private string $couleur;
    private string $marque;
    private float $prix;
    private string $dateAjout;
    private ?string $imageC;


    public function __construct(
        string $nom, 
        string $typeC, 
        int $pointure, 
        string $couleur, 
        string $marque,
        float $prix, 
        ?string $imageC = null,
        int $idC = 0,
        string $dateAjout = ''
    ) {
        $this->setNom($nom);
        $this->setTypeC($typeC);
        $this->setPointure($pointure);
        $this->setCouleur($couleur);
        $this->setMarque($marque);
        $this->setPrix($prix);
        $this->setImageC($imageC);
        $this->idC = $idC;
        $this->dateAjout = $dateAjout ?: date('Y-m-d');
    }

    // Getters
    public function getIdC(): int 
    {
        return $this->idC;
    }

    public function getNom(): string 
    {
        return $this->nom;
    }

    public function getTypeC(): string 
    {
        return $this->typeC;
    }

    public function getPointure(): int 
    {
        return $this->pointure;
    }

    public function getCouleur(): string 
    {

        return $this->couleur;
    }
    
    public function getMarque(): string 
    {
        return $this->marque;
    }

    public function getPrix(): float 
    {
        return $this->prix;
    }

    public function getDateAjout(): string 
    {
        return $this->dateAjout;
    }

    public function getImageC(): ?string 
    {
        return $this->imageC;
    }

    // Setters
    public function setNom(string $nom): void 
    {
        $this->nom = $nom;
    }

    public function setTypeC(string $typeC): void 
    {
        $this->typeC = $typeC;
    }

    public function setPointure(int $pointure): void 
    {
        $this->pointure = $pointure;
    }

    public function setCouleur(string $couleur): void 
    {
        $this->couleur = $couleur;
    }
    
    public function setMarque(string $marque): void 
    {
        $this->marque = $marque;
    }

    public function setPrix(float $prix): void 
    {
        $this->prix = max(0.0, $prix);
    }

    public function setImageC(?string $imageC): void 
    {
        $this->imageC = $imageC;
    }

    
    // enregistrer
    public function enregistrer(): bool 
    {
        $connection = connecter();
        if (!$connection) 
        {
            return false;
        }
        
        try 
        {
            $requete = "INSERT INTO Chaussure (nom, typeC, pointure, couleur, marque, prix, dateAjout, imageC) 
                        VALUES (:nom, :typeC, :pointure, :couleur, :marque, :prix, :dateAjout, :imageC)";
            $stmt = $connection->prepare($requete);
            $stmt->bindValue(':nom', $this->nom);
            $stmt->bindValue(':typeC', $this->typeC);
            $stmt->bindValue(':pointure', $this->pointure, PDO::PARAM_INT);
            $stmt->bindValue(':couleur', $this->couleur);
            $stmt->bindValue(':marque', $this->marque);
            $stmt->bindValue(':prix', $this->prix);
            $stmt->bindValue(':dateAjout', $this->dateAjout);
            $stmt->bindValue(':imageC', $this->imageC);
            
            $reussi = $stmt->execute();

            if ($reussi) 
            {
                $this->idC = $connection->lastInsertId();
            }
            
            return $reussi;
        } 
        catch (PDOException $e) 
        {
            echo "Erreur lors de l'enregistrement de la chaussure : " . $e->getMessage();
            return false;
        } 
        finally 
        {
            $connection = null;
        }
    }

    // modifier 

    public function modifier(): bool 
    {
        $connection = connecter();
        if (!$connection) 
        {
            return false;
        }
        
        try 
        {
            $requete = "UPDATE Chaussure 
                       SET nom = :nom, 
                           typeC = :typeC, 
                           pointure = :pointure, 
                           couleur = :couleur, 
                           marque = :marque,
                           prix = :prix, 
                           imageC = :imageC
                       WHERE idC = :idC";
                       
            $stmt = $connection->prepare($requete);
            $stmt->bindValue(':nom', $this->nom);
            $stmt->bindValue(':typeC', $this->typeC);
            $stmt->bindValue(':pointure', $this->pointure, PDO::PARAM_INT);
            $stmt->bindValue(':couleur', $this->couleur);
            $stmt->bindValue(':marque', $this->marque);
            $stmt->bindValue(':prix', $this->prix);
            $stmt->bindValue(':imageC', $this->imageC);
            $stmt->bindValue(':idC', $this->idC, PDO::PARAM_INT);
            
            return $stmt->execute();
        } 
        catch (PDOException $e) 
        {
            echo "Erreur lors de la modification de la chaussure : " . $e->getMessage();
            return false;
        } 
        finally {
            $connection = null;
        }
    }

    
    //supprimer

    public function supprimer(): bool 
    {
        $connection = connecter();
        if (!$connection) {
            return false;
        }
        
        try 
        {
    
            if ($this->imageC && file_exists(__DIR__ . '/../../' . $this->imageC)) {
                unlink(__DIR__ . '/../../' . $this->imageC);
            }
            
            $requete = "DELETE FROM Chaussure WHERE idC = :idC";
            $stmt = $connection->prepare($requete);
            $stmt->bindValue(':idC', $this->idC, PDO::PARAM_INT);
            
            return $stmt->execute();
        } 
        catch (PDOException $e) 
        {
            echo "Erreur lors de la suppression de la chaussure : " . $e->getMessage();
            return false;
        } 
        finally 
        {
            $connection = null;
        }
    }

    // trouver vetement par id
    public static function trouverParId(int $idC): ?Chaussure 
    {
        $connection = connecter();
        if (!$connection) {
            return null;
        }
        
        try {
            $requete = "SELECT * FROM Chaussure WHERE idC = :idC";
            $stmt = $connection->prepare($requete);
            $stmt->bindValue(':idC', $idC, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $res = $stmt->fetch(PDO::FETCH_OBJ);
                return new Chaussure(
                    $res->nom,
                    $res->typeC,
                    (int)$res->pointure,
                    $res->couleur,
                    $res->marque,
                    (float)$res->prix,
                    $res->imageC,
                    (int)$res->idC,
                    $res->dateAjout
                );
            }
            
            return null;
        } 
        catch (PDOException $e) 
        {
            echo "Erreur recherche chaussure: " . $e->getMessage();
            return null;
        } 
        finally 
        {
            $connection = null;
        }
    }

    // toutes les chaussures
    public static function toutesLesChaussures(): array 
    {
        $connection = connecter();
        if (!$connection) 
        {
            return [];
        }
        
        try 
        {
            $requete = "SELECT * FROM Chaussure ORDER BY nom";
            $stmt = $connection->prepare($requete);
            $stmt->execute();
            
            $chaussures = [];
            while ($res = $stmt->fetch(PDO::FETCH_OBJ)) {
                $chaussures[] = new Chaussure(
                    $res->nom,
                    $res->typeC,
                    (int)$res->pointure,
                    $res->couleur,
                    $res->marque,
                    (float)$res->prix,
                    $res->imageC,
                    (int)$res->idC,
                    $res->dateAjout
                );
            }
            
            return $chaussures;
        } 
        catch (PDOException $e) 
        {
            echo "Erreur liste chaussures: " . $e->getMessage();
            return [];
        } 
        finally 
        {
            $connection = null;
        }
    }

    // Rechercher des chaussures par mot-clé
    public static function rechercher(string $motCle): array 
    {
        if (empty($motCle)) 
        {
            return self::toutesLesChaussures();
        }
        
        $connection =connecter();
        if (!$connection) 
        {
            return [];
        }
        
        try 
        {
            $tableauMotsCles = explode(" ", $motCle);
            $conditions = [];
            $bindParams = [];
            
            foreach ($tableauMotsCles as $mot) 
            {
                $mot = rtrim($mot, "s"); // Suppression du "s" à la fin du mot
                if (strlen($mot) > 2) 
                {
                    $conditions[] = "nom LIKE ? OR typeC LIKE ? OR marque LIKE ?";
                    $bindParams[] = "%" . $mot . "%";
                    $bindParams[] = "%" . $mot . "%";
                    $bindParams[] = "%" . $mot . "%";
                }
            }
            
            if (empty($conditions)) 
            {
                return self::toutesLesChaussures();
            }
            
            $requete = "SELECT * FROM Chaussure WHERE " . implode(" OR ", $conditions) . " ORDER BY nom";
            $stmt = $connection->prepare($requete);
            $stmt->execute($bindParams);
            
            $chaussures = [];
            while ($res = $stmt->fetch(PDO::FETCH_OBJ)) 
            {
                $chaussures[] = new Chaussure(
                    $res->nom,
                    $res->typeC,
                    (int)$res->pointure,
                    $res->couleur,
                    $res->marque,
                    (float)$res->prix,
                    $res->imageC,
                    (int)$res->idC,
                    $res->dateAjout
                );
            }
            
            return $chaussures;
        } 
        catch (PDOException $e) 
        {
            echo "Erreur recherche chaussures: " . $e->getMessage();
            return [];
        } 
        finally 
        {
            $connection = null;
        }
    }
}
?>