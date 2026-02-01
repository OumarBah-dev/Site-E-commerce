<?php
class UploaderImage 
{
    private string $targetDir;
    private array  $allowedTypes;
    private int $maxSize;
    private array $erreurs;
    private string $type;

    public function __construct(string $type)
    {
        $this->type = $type;
        $this->targetDir = __DIR__."/../../uploads/".$type."/";
        $this->allowedTypes =['image/jpeg','image/png','image/gif'];
        $this->maxSize = 5242880; // 5MB
        $this->erreurs = [];

        // Vérification et création du dossier avec gestion d'erreurs
        if(!file_exists($this->targetDir)) {
            try {
                mkdir($this->targetDir, 0755, true);
                // Vérification des permissions
                if(!is_writable($this->targetDir)) {
                    throw new Exception("Le dossier {$this->targetDir} n'est pas accessible en écriture");
                }
            } catch(Exception $e) {
                $this->erreurs[] = "Erreur lors de la création du dossier: " . $e->getMessage();
            }
        }
    }

    public function upload(array $file): ?string 
    {
        if(!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $this->erreurs[] = "Erreur lors du téléchargement du fichier";
            return null;
        }

        if(!in_array($file['type'],$this->allowedTypes)) {
            $this->erreurs[]="Type de fichier non autorisé. Seuls les formats JPEG, PNG et GIF sont acceptés";
            return null;
        }

        if($file['size'] > $this->maxSize) {
            $this->erreurs[] = "Le fichier est trop volumineux. Taille maximale: " . ($this->maxSize / 1048576) . " MB";
            return null;
        }

        // Génération d'un nom de fichier unique et sécurisé
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileName = uniqid('img_') . '.' . $fileExtension;
        $targetFilePath = $this->targetDir . $fileName;

        try {
            if(move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                // Définition des permissions correctes
                chmod($targetFilePath, 0644);
                return "uploads/".$this->type."/".$fileName;
            } else {
                $this->erreurs[] = "Une erreur est survenue lors de l'upload du fichier.";
            }
        } catch(Exception $e) {
            $this->erreurs[] = "Erreur technique lors de l'upload: " . $e->getMessage();
        }
        return null;
    }

    public function getErreurs(): array 
    {
        return $this->erreurs;
    }

    // Nouvelle méthode pour obtenir le chemin complet d'une image
    public function getFullImagePath(string $relativePath): string
    {
        return $this->targetDir . basename($relativePath);
    }
}
?>