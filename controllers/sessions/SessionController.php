<?php

class SessionController extends BaseController
{
    protected function resolveModel()
    {
        return new ModelSession();
    }

    /**
     * Nettoie et valide le lien URL de l'image de session (retourne null si vide, false si invalide)
     */
    private function sanitizeImageUrl(?string $rawUrl): string|null|false
    {
        $url = trim((string)$rawUrl);
        if ($url === '') {
            return null;
        }
        if (mb_strlen($url) > 500) {
            $this->error("Le lien de l'image ne doit pas dépasser 500 caractères.");
            return false;
        }
        if (!preg_match('#^(https?://|/)[^\s<>"\']+$#iu', $url)) {
            $this->error("Veuillez saisir un lien d'image valide commençant par http:// ou https://.");
            return false;
        }
        return $url;
    }

    public function list()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $this->loadView('../views/sessions/list.php');
    }

    public function apiList()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $stmt = $this->model->getCon()->prepare("
            SELECT s.*, a.libelle_annee, z.libelle_zone 
            FROM sessions s 
            LEFT JOIN annees a ON a.code_annee = s.annee_code 
            LEFT JOIN zones z ON z.code_zone = s.zone_code 
            WHERE s.etablissement_code = ? AND s.zone_code = ? AND s.annee_code = ?
            ORDER BY s.id_session DESC
        ");
        $stmt->execute([Context::etablissement(), Context::zone(), Context::annee()]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $data = [];
        foreach ($items as $i) {
            $id = $i['id_session'];
            $idCrypte = $this->validator->crypter($id);

            $days = (int)($i['nombre_jour_session'] ?? 0);
            if ($days <= 0 && !empty($i['date_debut_session']) && !empty($i['date_fin_session'])) {
                try {
                    $d1 = new DateTime($i['date_debut_session']);
                    $d2 = new DateTime($i['date_fin_session']);
                    $days = $d1->diff($d2)->days + 1;
                } catch (\Throwable $e) {
                    $days = 0;
                }
            }
            $i['nombre_jour_session'] = $days;

            $data[] = array_merge($i, [
                'id' => $id,
                'editId' => $idCrypte
            ]);
        }
        $this->json(['data' => $data]);
    }

    public function add()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $data = $_POST;
        unset($data['csrf_token']);

        $cleanImage = $this->sanitizeImageUrl($data['image_session'] ?? null);
        if ($cleanImage === false) {
            return;
        }
        $data['image_session'] = $cleanImage;

        $userCode = Context::user();
        $etabCode = Context::etablissement();
        $zoneCode = !empty($data['zone_code']) ? $data['zone_code'] : Context::zone();
        
        // Priorité stricte au champ annee_code soumis dans le formulaire
        $anneeCode = !empty($data['annee_code']) ? trim($data['annee_code']) : Context::annee();

        if (empty($anneeCode)) {
            $this->error("L'année d'activité est obligatoire. Veuillez sélectionner une année d'exercice valide ou configurer une année active.");
            return;
        }

        // Vérification de l'existence de l'année sélectionnée dans la table annees
        $stmtAnneeCheck = $this->model->getCon()->prepare("SELECT code_annee FROM annees WHERE code_annee = ? LIMIT 1");
        $stmtAnneeCheck->execute([$anneeCode]);
        if (!$stmtAnneeCheck->fetch()) {
            $this->error("L'année d'activité sélectionnée est invalide ou introuvable en base de données. Veuillez sélectionner une année valide.");
            return;
        }

        if (empty($userCode) || empty($etabCode) || empty($zoneCode)) {
            $this->error("Erreur d'insertion : L'utilisateur connecté, la zone commerciale et l'établissement sont obligatoires et ne peuvent pas être null.");
            return;
        }

        $libelle = trim((string)($data['libelle_session'] ?? ''));
        if ($libelle === '') {
            $this->error("Le libellé de la session est obligatoire.");
            return;
        }
        $data['libelle_session'] = $libelle;

        if (!$this->assertUniqueLibelle($libelle, $anneeCode, $zoneCode, $etabCode)) {
            return;
        }

        if (empty($data['code_session'])) {
            $data['code_session'] = $this->validator->generateCode('sessions', 'code_session', 'SES-', 8);
        }
        $data['statut_session'] = $data['statut_session'] ?? 'inactif';
        $data['created_at_session'] = date('Y-m-d H:i:s');
        
        $cols = $this->model->getCon()->query("DESCRIBE sessions")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('user_code', $cols)) $data['user_code'] = $userCode;
        if (in_array('etablissement_code', $cols)) $data['etablissement_code'] = $etabCode;
        if (in_array('annee_code', $cols)) $data['annee_code'] = $anneeCode;
        if (in_array('zone_code', $cols)) $data['zone_code'] = $zoneCode;

        $filteredData = array_intersect_key($data, array_flip($cols));
        if ($this->model->create($filteredData)) {
            $this->success('Session d\'activité créée avec succès!');
        } else {
            $this->error('Erreur lors de la création de la session');
        }
    }

    public function edit()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $id = (int)$this->post('id_session');
        if (!$id) { $this->error('Identifiant invalide'); return; }
        $existing = $this->model->getById($id);
        if (!$existing || $existing['etablissement_code'] !== Context::etablissement() || $existing['zone_code'] !== Context::zone() || $existing['annee_code'] !== Context::annee()) {
            $this->error('Session introuvable ou non autorisée');
            return;
        }

        $data = $_POST;
        unset($data['csrf_token']);

        if (array_key_exists('image_session', $data)) {
            $cleanImage = $this->sanitizeImageUrl($data['image_session']);
            if ($cleanImage === false) {
                return;
            }
            $data['image_session'] = $cleanImage;
        }

        if (!empty($data['annee_code'])) {
            $stmtAnneeCheck = $this->model->getCon()->prepare("SELECT code_annee FROM annees WHERE code_annee = ? LIMIT 1");
            $stmtAnneeCheck->execute([$data['annee_code']]);
            if (!$stmtAnneeCheck->fetch()) {
                $this->error("L'année d'activité sélectionnée est invalide ou introuvable.");
                return;
            }
        }

        $libelle = array_key_exists('libelle_session', $data)
            ? trim((string)$data['libelle_session'])
            : trim((string)($existing['libelle_session'] ?? ''));
        if ($libelle === '') {
            $this->error("Le libellé de la session est obligatoire.");
            return;
        }
        $data['libelle_session'] = $libelle;

        $targetAnnee = !empty($data['annee_code']) ? trim((string)$data['annee_code']) : ($existing['annee_code'] ?? '');
        $targetZone = !empty($data['zone_code']) ? trim((string)$data['zone_code']) : ($existing['zone_code'] ?? '');
        if (!$this->assertUniqueLibelle($libelle, $targetAnnee, $targetZone, $existing['etablissement_code'], $id)) {
            return;
        }

        $data['updated_at_session'] = date('Y-m-d H:i:s');

        $cols = $this->model->getCon()->query("DESCRIBE sessions")->fetchAll(PDO::FETCH_COLUMN);
        $filteredData = array_intersect_key($data, array_flip($cols));
        if ($this->model->update($filteredData, $id)) {
            $this->success('Session d\'activité modifiée avec succès!');
        } else {
            $this->error('Erreur lors de la modification');
        }
    }

    public function changer()
    {
        $this->requirePost(false);
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $id = $this->post('id');
        if ($id && ($item = $this->model->getById($id))) {
            if ($item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                $this->error('Session introuvable');
                return;
            }
            if ($this->model->toggleStatus($id)) {
                $this->success('Statut mis à jour avec succès!', ['reload' => true]);
            } else {
                $this->error('Erreur lors de la mise à jour du statut');
            }
        } else {
            $this->error('Session introuvable');
        }
    }

    public function details($details)
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        try {
            $id = $this->validator->decrypter($details);
            $item = $this->model->getById($id);
            if (!$item || $item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                $this->renderNotFound("La session demandée est introuvable.");
                return;
            }
            
            $sessionCode = $item['code_session'];
            $etabCode = Context::etablissement();
            $zoneCode = Context::zone();
            $anneeCode = Context::annee();

            // Année liée
            $stmtAnnee = $this->model->getCon()->prepare("SELECT * FROM annees WHERE code_annee = ?");
            $stmtAnnee->execute([$item['annee_code'] ?? '']);
            $annee = $stmtAnnee->fetch(PDO::FETCH_ASSOC) ?: [];

            // Packs de cette session
            $stmtPacks = $this->model->getCon()->prepare("
                SELECT * FROM packs 
                WHERE session_code = ? AND etablissement_code = ? AND zone_code = ? AND annee_code = ?
                ORDER BY libelle_pack ASC
            ");
            $stmtPacks->execute([$sessionCode, $etabCode, $zoneCode, $anneeCode]);
            $packs = $stmtPacks->fetchAll(PDO::FETCH_ASSOC);

            // Souscriptions de cette session
            $stmtSous = $this->model->getCon()->prepare("
                SELECT s.*, c.nom_client, c.prenom_client, p.libelle_pack 
                FROM souscriptions s 
                LEFT JOIN clients c ON c.code_client = s.client_code 
                LEFT JOIN packs p ON p.code_pack = s.pack_code AND p.etablissement_code = ? AND p.zone_code = ? AND p.annee_code = ?
                WHERE s.session_code = ? AND s.etablissement_code = ? AND s.zone_code = ? AND s.annee_code = ?
                ORDER BY s.id_souscription DESC 
                LIMIT 50
            ");
            $stmtSous->execute([
                $etabCode, $zoneCode, $anneeCode,
                $sessionCode,
                $etabCode, $zoneCode, $anneeCode
            ]);
            $souscriptions = $stmtSous->fetchAll(PDO::FETCH_ASSOC);

            // Stats financières
            $stmtStats = $this->model->getCon()->prepare("
                SELECT 
                    COUNT(DISTINCT s.id_souscription) as total_souscriptions,
                    COALESCE(SUM(s.montant_total_cotise), 0) as total_cotise,
                    COALESCE(SUM(s.montant_total_prevu), 0) as total_prevu
                FROM souscriptions s 
                WHERE s.session_code = ? AND s.etablissement_code = ? AND s.zone_code = ? AND s.annee_code = ?
            ");
            $stmtStats->execute([$sessionCode, $etabCode, $zoneCode, $anneeCode]);
            $stats = $stmtStats->fetch(PDO::FETCH_ASSOC) ?: ['total_souscriptions' => 0, 'total_cotise' => 0, 'total_prevu' => 0];

            $encryptedId = $this->validator->crypter($id);
        } catch (Exception $e) {
            $this->renderNotFound("La session demandée est introuvable.");
            return;
        }

        $this->loadView('../views/sessions/details.php', [
            'item' => $item,
            'annee' => $annee,
            'packs' => $packs,
            'souscriptions' => $souscriptions,
            'stats' => $stats,
            'encryptedId' => $encryptedId
        ]);
    }

    public function edition($details)
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        try {
            $id = $this->validator->decrypter($details);
            $item = $this->model->getById($id);
            if (!$item || $item['etablissement_code'] !== Context::etablissement() || $item['zone_code'] !== Context::zone() || $item['annee_code'] !== Context::annee()) {
                header('Location: ' . RACINE . 'session/list'); exit();
            }
            $encryptedId = $this->validator->crypter($id);
        } catch (Exception $e) {
            header('Location: ' . RACINE . 'session/list'); exit();
        }

        $currentAnneeCode = $item['annee_code'] ?? '';
        $sqlAnnees = "SELECT * FROM annees WHERE statut_annee IN ('actif', 'planifie')";
        if (!empty($currentAnneeCode)) {
            $sqlAnnees .= " OR code_annee = " . $this->model->getCon()->quote($currentAnneeCode);
        }
        $sqlAnnees .= " ORDER BY (statut_annee = 'actif') DESC, id_annee DESC";

        $annees = $this->model->getCon()->query($sqlAnnees)->fetchAll(PDO::FETCH_ASSOC);
        $zones = $this->model->getCon()->query("SELECT * FROM zones ORDER BY libelle_zone ASC")->fetchAll(PDO::FETCH_ASSOC);
        $this->loadView('../views/sessions/edit.php', [
            'item' => $item, 
            'annees' => $annees,
            'zones' => $zones,
            'encryptedId' => $encryptedId
        ]);
    }

    public function formulaire()
    {
        $this->requirePermission('GESTIONNAIRE_MANAGE_SESSIONS');
        $annees = $this->model->getCon()->query("SELECT * FROM annees WHERE statut_annee IN ('actif', 'planifie') ORDER BY (statut_annee = 'actif') DESC, id_annee DESC")->fetchAll(PDO::FETCH_ASSOC);
        $zones = $this->model->getCon()->query("SELECT * FROM zones ORDER BY libelle_zone ASC")->fetchAll(PDO::FETCH_ASSOC);
        $this->loadView('../views/sessions/edit.php', [
            'item' => [],
            'annees' => $annees,
            'zones' => $zones
        ]);
    }

    /**
     * Vérifie qu'aucune session n'utilise déjà le même libellé dans la même année, zone et établissement.
     */
    private function assertUniqueLibelle(string $libelle, string $anneeCode, string $zoneCode, string $etabCode, int $excludeId = 0): bool
    {
        $sql = "
            SELECT id_session
            FROM sessions
            WHERE LOWER(TRIM(libelle_session)) = LOWER(TRIM(?))
              AND annee_code = ?
              AND etablissement_code = ?
              AND COALESCE(zone_code, '') = ?
        ";
        $params = [$libelle, $anneeCode, $etabCode, $zoneCode];
        if ($excludeId > 0) {
            $sql .= " AND id_session != ?";
            $params[] = $excludeId;
        }
        $sql .= " LIMIT 1";

        $stmt = $this->model->getCon()->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetch()) {
            $this->error("Une session avec le libellé « {$libelle} » existe déjà pour cette année et cette zone.");
            return false;
        }

        return true;
    }
}
