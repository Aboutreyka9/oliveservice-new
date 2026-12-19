<?php

class PackController extends BaseController
{
    protected function resolveModel()
    {
        return new ModelPack();
    }

    /**
     * Nettoie et valide le lien URL de l'image du pack (retourne null si vide, false si invalide)
     */
    private function sanitizeImageUrl(?string $rawUrl): string|null|false
    {
        $url = trim((string)$rawUrl);
        if ($url === '') {
            return null;
        }
        if (mb_strlen($url) > 255) {
            $this->error("Le lien de l'image ne doit pas dépasser 255 caractères.");
            return false;
        }
        if (
            !preg_match('#^(https?://|/)[^\s<>"\']+$#iu', $url)
            && !preg_match('#^[a-zA-Z0-9._-]+\.(jpe?g|png|webp|gif|svg)$#i', $url)
        ) {
            $this->error("Veuillez saisir un lien d'image valide commençant par http:// ou https://.");
            return false;
        }
        return $url;
    }

    /**
     * Valide (extension, MIME, taille brute <= 2 Mo) et optimise une image uploadée au format WebP
     */
    private function optimizeUploadedImageToWebp(array $file, ?string $oldImage = null): string|false
    {
        $errCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
            $this->error("L'image brute dépasse la taille maximale autorisée (2 Mo maximum).");
            return false;
        }
        if ($errCode !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $this->error("Erreur lors du téléversement du fichier image.");
            return false;
        }

        $maxBytes = 2 * 1024 * 1024; // 2 Mo
        $rawSize = (int)($file['size'] ?? 0);
        if ($rawSize <= 0 || $rawSize > $maxBytes) {
            $this->error("La taille de l'image brute doit être comprise entre 1 octet et 2 Mo maximum.");
            return false;
        }

        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowedExts, true)) {
            $this->error("Extension non autorisée (.{$ext}). Formats acceptés : JPG, JPEG, PNG, WEBP, GIF.");
            return false;
        }

        $tmpPath = $file['tmp_name'];
        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string)finfo_file($finfo, $tmpPath);
                finfo_close($finfo);
            }
        }
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if ($mime !== '' && !in_array($mime, $allowedMimes, true)) {
            $this->error("Le fichier envoyé n'est pas une image valide ({$mime}).");
            return false;
        }

        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
            $this->error("Impossible de lire les dimensions de l'image téléchargée.");
            return false;
        }

        $srcWidth = (int)$imgInfo[0];
        $srcHeight = (int)$imgInfo[1];
        if ($srcWidth > 8000 || $srcHeight > 8000) {
            $this->error("Les dimensions de l'image sont trop élevées (8000x8000 px max).");
            return false;
        }

        if (!extension_loaded('gd') || !function_exists('imagewebp')) {
            $this->error("L'extension PHP GD avec support WebP est requise pour optimiser l'image.");
            return false;
        }

        $srcImg = match ($imgInfo['mime'] ?? $mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmpPath),
            'image/png' => @imagecreatefrompng($tmpPath),
            'image/webp' => @imagecreatefromwebp($tmpPath),
            'image/gif' => @imagecreatefromgif($tmpPath),
            default => false,
        };

        if (!$srcImg) {
            $this->error("Le fichier image est corrompu ou illisible.");
            return false;
        }

        // Correction d'orientation EXIF pour les photos JPEG
        if (($imgInfo['mime'] ?? $mime) === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmpPath);
            if (!empty($exif['Orientation'])) {
                $angle = match ((int)$exif['Orientation']) {
                    3 => 180,
                    6 => -90,
                    8 => 90,
                    default => 0,
                };
                if ($angle !== 0 && function_exists('imagerotate')) {
                    $rotated = @imagerotate($srcImg, $angle, 0);
                    if ($rotated) {
                        imagedestroy($srcImg);
                        $srcImg = $rotated;
                        $srcWidth = imagesx($srcImg);
                        $srcHeight = imagesy($srcImg);
                    }
                }
            }
        }

        // Redimensionnement proportionnel si l'image dépasse 1200 px
        $maxDim = 1200;
        $dstWidth = $srcWidth;
        $dstHeight = $srcHeight;
        if ($srcWidth > $maxDim || $srcHeight > $maxDim) {
            $ratio = min($maxDim / $srcWidth, $maxDim / $srcHeight);
            $dstWidth = max(1, (int)round($srcWidth * $ratio));
            $dstHeight = max(1, (int)round($srcHeight * $ratio));
        }

        $dstImg = imagecreatetruecolor($dstWidth, $dstHeight);
        imagealphablending($dstImg, false);
        imagesavealpha($dstImg, true);
        $transparent = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
        imagefilledrectangle($dstImg, 0, 0, $dstWidth, $dstHeight, $transparent);

        if (function_exists('imagepalettetotruecolor') && !imageistruecolor($srcImg)) {
            @imagepalettetotruecolor($srcImg);
        }

        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $dstWidth, $dstHeight, $srcWidth, $srcHeight);

        $uploadDir = __DIR__ . '/../../public/assets/images/packs/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $filename = 'pack_' . time() . '_' . bin2hex(random_bytes(4)) . '.webp';
        $destPath = $uploadDir . $filename;
        $saved = @imagewebp($dstImg, $destPath, 82);

        imagedestroy($srcImg);
        imagedestroy($dstImg);

        if (!$saved || !file_exists($destPath)) {
            $this->error("Échec lors de l'enregistrement de l'image optimisée au format WebP.");
            return false;
        }

        // Supprimer l'ancien fichier local remplacé s'il existe
        if (!empty($oldImage) && !preg_match('#^(https?://|/)#i', $oldImage)) {
            $oldPath = $uploadDir . basename($oldImage);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        return $filename;
    }

    public function getStats(): array
    {
        $etabCode = Context::etablissement();
        $zoneCode = Context::zone();
        $anneeCode = Context::annee();

        $sql = "
            SELECT p.*, 
                   s.nombre_jour_session
            FROM packs p
            LEFT JOIN sessions s ON s.code_session = p.session_code AND s.etablissement_code = ? AND s.zone_code = ? AND s.annee_code = ?
            WHERE p.etablissement_code = ? AND p.zone_code = ? AND p.annee_code = ?
        ";
        $stmt = $this->model->getCon()->prepare($sql);
        $stmt->execute([
            $etabCode, $zoneCode, $anneeCode,
            $etabCode, $zoneCode, $anneeCode
        ]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $totalPacks = count($items);
        $nbActif = 0;
        $nbInactif = 0;
        $sumPrixJour = 0;

        foreach ($items as $p) {
            $isActif = (($p['statut_pack'] ?? '') === 'actif');
            if ($isActif) {
                $nbActif++;
                $sumPrixJour += (float)($p['prix_cotisation_pack'] ?? 0);
            } else {
                $nbInactif++;
            }
        }

        $avgPrixJour = $nbActif > 0 ? round($sumPrixJour / $nbActif, 2) : 0;

        $stmtArt = $this->model->getCon()->query("SELECT COUNT(*) FROM articles WHERE statut_article = 'actif'");
        $totalArticles = $stmtArt ? (int)$stmtArt->fetchColumn() : 0;

        return [
            'total_packs' => $totalPacks,
            'nb_actif' => $nbActif,
            'nb_inactif' => $nbInactif,
            'avg_prix_jour' => $avgPrixJour,
            'total_articles' => $totalArticles
        ];
    }

    public function list()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $stats = $this->getStats();
        $this->loadView('../views/packs/list.php', ['stats' => $stats]);
    }

    public function apiList()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $etabCode = Context::etablissement();
        $zoneCode = Context::zone();
        $anneeCode = Context::annee();

        $sql = "
            SELECT p.*, 
                   c.libelle_categorie_pack,
                   s.libelle_session,
                   s.nombre_jour_session,
                   z.libelle_zone,
                   a.libelle_annee
            FROM packs p
            LEFT JOIN categorie_packs c ON c.code_categorie_pack = p.categorie_pack_code
            LEFT JOIN sessions s ON s.code_session = p.session_code AND s.etablissement_code = ? AND s.zone_code = ? AND s.annee_code = ?
            LEFT JOIN zones z ON z.code_zone = p.zone_code
            LEFT JOIN annees a ON a.code_annee = p.annee_code
            WHERE p.etablissement_code = ? AND p.zone_code = ? AND p.annee_code = ?
            ORDER BY p.annee_code ASC, p.zone_code ASC, p.id_pack DESC
        ";
        $stmt = $this->model->getCon()->prepare($sql);
        $stmt->execute([
            $etabCode, $zoneCode, $anneeCode,
            $etabCode, $zoneCode, $anneeCode
        ]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $data = [];

        foreach ($items as $i) {
            $id = $i['id_pack'];
            $idCrypte = $this->validator->crypter($id);
            $prixCotis = (float)($i['prix_cotisation_pack'] ?? 0);
            $nbJours = (int)($i['nombre_jour_session'] ?? 0);
            $montantTotal = $prixCotis * $nbJours;

            $data[] = array_merge($i, [
                'id' => $id,
                'editId' => $idCrypte,
                'libelle_annee' => $i['libelle_annee'] ?? ($i['annee_code'] ?? '-'),
                'libelle_categorie' => $i['libelle_categorie_pack'] ?? ($i['categorie_pack_code'] ?? '-'),
                'libelle_session' => $i['libelle_session'] ?? ($i['session_code'] ?? '-'),
                'libelle_zone' => $i['libelle_zone'] ?? ($i['zone_code'] ?? '-'),
                'nombre_jour_session' => $nbJours,
                'montant_total' => $montantTotal
            ]);
        }
        $stats = $this->getStats();
        $this->json([
            'data' => $data,
            'stats' => $stats
        ]);
    }

    public function add()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $data = $_POST;
        unset($data['csrf_token']);

        $userCode = Context::user();
        $etabCode = Context::etablissement();
        $zoneCode = !empty($data['zone_code']) ? $data['zone_code'] : Context::zone();

        // Priorité : 1. annee_code soumis > 2. annee de la session sélectionnée > 3. Context::annee()
        $anneeCode = !empty($data['annee_code']) ? trim($data['annee_code']) : '';
        if (empty($anneeCode) && !empty($data['session_code'])) {
            $stmtSess = $this->model->getCon()->prepare("SELECT annee_code FROM sessions WHERE code_session = ? LIMIT 1");
            $stmtSess->execute([$data['session_code']]);
            $anneeCode = $stmtSess->fetchColumn() ?: '';
        }
        if (empty($anneeCode)) {
            $anneeCode = Context::annee();
        }

        if (empty($anneeCode)) {
            $this->error("L'année d'activité est obligatoire pour créer un pack. Veuillez sélectionner une session avec une année valide ou configurer une année active.");
            return;
        }

        // Vérifier l'existence dans annees
        $stmtAnneeCheck = $this->model->getCon()->prepare("SELECT code_annee FROM annees WHERE code_annee = ? LIMIT 1");
        $stmtAnneeCheck->execute([$anneeCode]);
        if (!$stmtAnneeCheck->fetch()) {
            $this->error("L'année d'activité sélectionnée pour le pack est invalide ou introuvable.");
            return;
        }

        if (empty($userCode) || empty($etabCode) || empty($zoneCode)) {
            $this->error("Erreur d'insertion : L'utilisateur connecté, la zone commerciale et l'établissement sont obligatoires et ne peuvent pas être null.");
            return;
        }

        if (!empty($data['libelle_pack'])) {
            $conditions = [
                'session_code' => $data['session_code'] ?? '',
                'categorie_pack_code' => $data['categorie_pack_code'] ?? '',
                'zone_code' => $zoneCode,
                'libelle_pack' => $data['libelle_pack'] ?? '',
                'etablissement_code' => $etabCode,
                'annee_code' => $anneeCode
            ];
            if (!$this->checkUniquePair('packs', $conditions, 'Pack (Session + Catégorie + Zone + Nom)')) return;
        }

        if (empty($data['code_pack'])) {
            $data['code_pack'] = $this->validator->generateCode('packs', 'code_pack', 'PCK-', 8);
        }
        $data['statut_pack'] = $data['statut_pack'] ?? 'actif';
        $data['created_at_pack'] = date('Y-m-d H:i:s');
        if (isset($data['montant_pack'])) {
            unset($data['montant_pack']);
        }

        $imageMode = trim((string)($data['image_mode'] ?? ''));
        $hasUploadedFile = isset($_FILES['image_pack_file']) && ($_FILES['image_pack_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($hasUploadedFile) {
            $webpFilename = $this->optimizeUploadedImageToWebp($_FILES['image_pack_file']);
            if ($webpFilename === false) {
                return;
            }
            $data['image_pack'] = $webpFilename;
        } elseif ($imageMode === 'file') {
            $data['image_pack'] = null;
        } else {
            $cleanImage = $this->sanitizeImageUrl($data['image_pack'] ?? null);
            if ($cleanImage === false) {
                return;
            }
            $data['image_pack'] = $cleanImage;
        }

        $cols = $this->model->getCon()->query("DESCRIBE packs")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('user_code', $cols)) $data['user_code'] = $userCode;
        if (in_array('etablissement_code', $cols)) $data['etablissement_code'] = $etabCode;
        if (in_array('annee_code', $cols)) $data['annee_code'] = $anneeCode;
        if (in_array('zone_code', $cols)) $data['zone_code'] = $zoneCode;

        $filteredData = array_intersect_key($data, array_flip($cols));
        if ($this->model->create($filteredData)) {
            // Traiter la liste des articles du pack s'il y en a
            if (!empty($_POST['articles']) && is_array($_POST['articles'])) {
                $this->model->syncArticles($data['code_pack'], $_POST['articles'], $anneeCode, $etabCode, $zoneCode);
            }
            $this->success('Pack créé avec succès!');
        } else {
            $this->error('Erreur lors de la création du pack');
        }
    }

    public function edit()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $id = (int)$this->post('id_pack');
        if (!$id) { $this->error('Identifiant invalide'); return; }
        $data = $_POST;
        unset($data['csrf_token']);

        $pack = $this->model->getById($id);
        if (!$pack || $pack['etablissement_code'] !== Context::etablissement() || $pack['zone_code'] !== Context::zone() || $pack['annee_code'] !== Context::annee()) {
            $this->error('Pack introuvable ou non autorisé'); 
            return; 
        }

        if (!empty($data['libelle_pack'])) {
            $conditions = [
                'session_code' => $data['session_code'] ?? $pack['session_code'],
                'categorie_pack_code' => $data['categorie_pack_code'] ?? $pack['categorie_pack_code'],
                'zone_code' => $data['zone_code'] ?? $pack['zone_code'],
                'libelle_pack' => $data['libelle_pack'] ?? $pack['libelle_pack']
            ];
            if (!$this->checkUniquePair('packs', $conditions, 'Pack (Session + Catégorie + Zone + Nom)', 'id_pack', $id)) return;
        }

        $data['updated_at_pack'] = date('Y-m-d H:i:s');
        if (isset($data['montant_pack'])) {
            unset($data['montant_pack']);
        }

        $imageMode = trim((string)($data['image_mode'] ?? ''));
        $removeImage = !empty($data['remove_image_pack']) && (string)$data['remove_image_pack'] === '1';
        $hasUploadedFile = isset($_FILES['image_pack_file']) && ($_FILES['image_pack_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($hasUploadedFile) {
            $webpFilename = $this->optimizeUploadedImageToWebp($_FILES['image_pack_file'], $pack['image_pack'] ?? null);
            if ($webpFilename === false) {
                return;
            }
            $data['image_pack'] = $webpFilename;
        } elseif ($removeImage) {
            if (!empty($pack['image_pack']) && !preg_match('#^(https?://|/)#i', (string)$pack['image_pack'])) {
                $oldPath = __DIR__ . '/../../public/assets/images/packs/' . basename((string)$pack['image_pack']);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $data['image_pack'] = null;
        } elseif ($imageMode === 'file') {
            // Aucun nouveau fichier uploadé et pas de suppression demandée : conserver l'image existante
            unset($data['image_pack']);
        } elseif (array_key_exists('image_pack', $data)) {
            $cleanImage = $this->sanitizeImageUrl($data['image_pack']);
            if ($cleanImage === false) {
                return;
            }
            $data['image_pack'] = $cleanImage;
        }

        $cols = $this->model->getCon()->query("DESCRIBE packs")->fetchAll(PDO::FETCH_COLUMN);
        $filteredData = array_intersect_key($data, array_flip($cols));
        if ($this->model->update($filteredData, $id)) {
            if (isset($_POST['articles']) && is_array($_POST['articles'])) {
                $anneeCode = Context::annee();
                $etabCode = Context::etablissement();
                $zoneCode = $pack['zone_code'] ?? Context::zone();
                $this->model->syncArticles($pack['code_pack'], $_POST['articles'], $anneeCode, $etabCode, $zoneCode);
            }
            $this->success('Pack modifié avec succès!');
        } else {
            $this->error('Erreur lors de la modification');
        }
    }

    public function changer()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $id = $this->post('id');
        if ($id && ($item = $this->model->getById($id))) {
            if ($item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                $this->error('Pack introuvable');
                return;
            }
            if ($this->model->toggleStatus($id)) {
                $this->success('Statut mis à jour avec succès!', ['reload' => true]);
            } else {
                $this->error('Erreur lors de la mise à jour du statut');
            }
        } else {
            $this->error('Pack introuvable');
        }
    }

    public function details($details)
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        try {
            $id = $this->validator->decrypter($details);
            $item = $this->model->getPackDetails($id);
            if (!$item || $item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                $this->renderNotFound("Le pack demandé est introuvable.");
                return;
            }
            $packArticles = $this->model->getArticles($item['code_pack']);
            $encryptedId = $this->validator->crypter($id);
        } catch (Exception $e) {
            $this->renderNotFound("Le pack demandé est introuvable.");
            return;
        }
        $this->loadView('../views/packs/details.php', [
            'item' => $item,
            'packArticles' => $packArticles,
            'encryptedId' => $encryptedId
        ]);
    }

    public function edition($details)
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        try {
            $id = $this->validator->decrypter($details);
            $item = $this->model->getById($id);
            if (!$item || $item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                header('Location: ' . RACINE . 'pack/list'); exit();
            }
            $packArticles = $this->model->getArticles($item['code_pack']);
            $encryptedId = $this->validator->crypter($id);
        } catch (Exception $e) {
            header('Location: ' . RACINE . 'pack/list'); exit();
        }

        $etabCode = Context::etablissement();
        $zoneCode = Context::zone();
        $anneeCode = Context::annee();

        $categories = $this->model->getCon()->query("SELECT code_categorie_pack, libelle_categorie_pack FROM categorie_packs WHERE statut_categorie_pack='actif'")->fetchAll(PDO::FETCH_ASSOC);

        $stmtSessions = $this->model->getCon()->prepare("
            SELECT code_session, libelle_session, nombre_jour_session 
            FROM sessions 
            WHERE statut_session='actif' AND etablissement_code = ? AND zone_code = ? AND annee_code = ?
        ");
        $stmtSessions->execute([$etabCode, $zoneCode, $anneeCode]);
        $sessions = $stmtSessions->fetchAll(PDO::FETCH_ASSOC);

        $zones = $this->model->getCon()->query("SELECT code_zone, libelle_zone FROM zones WHERE statut_zone='actif'")->fetchAll(PDO::FETCH_ASSOC);
        $articles = $this->model->getCon()->query("SELECT code_article, libelle_article FROM articles WHERE statut_article='actif'")->fetchAll(PDO::FETCH_ASSOC);

        $this->loadView('../views/packs/edit.php', [
            'item' => $item,
            'packArticles' => $packArticles,
            'categories' => $categories,
            'sessions' => $sessions,
            'zones' => $zones,
            'articles' => $articles,
            'encryptedId' => $encryptedId
        ]);
    }

    public function formulaire()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_PACKS');
        $etabCode = Context::etablissement();
        $zoneCode = Context::zone();
        $anneeCode = Context::annee();

        $categories = $this->model->getCon()->query("SELECT code_categorie_pack, libelle_categorie_pack FROM categorie_packs WHERE statut_categorie_pack='actif'")->fetchAll(PDO::FETCH_ASSOC);

        $stmtSessions = $this->model->getCon()->prepare("
            SELECT code_session, libelle_session, nombre_jour_session 
            FROM sessions 
            WHERE statut_session='actif' AND etablissement_code = ? AND zone_code = ? AND annee_code = ?
        ");
        $stmtSessions->execute([$etabCode, $zoneCode, $anneeCode]);
        $sessions = $stmtSessions->fetchAll(PDO::FETCH_ASSOC);

        $zones = $this->model->getCon()->query("SELECT code_zone, libelle_zone FROM zones WHERE statut_zone='actif'")->fetchAll(PDO::FETCH_ASSOC);
        $articles = $this->model->getCon()->query("SELECT code_article, libelle_article FROM articles WHERE statut_article='actif'")->fetchAll(PDO::FETCH_ASSOC);

        $this->loadView('../views/packs/edit.php', [
            'item' => [],
            'packArticles' => [],
            'categories' => $categories,
            'sessions' => $sessions,
            'zones' => $zones,
            'articles' => $articles
        ]);
    }
}
