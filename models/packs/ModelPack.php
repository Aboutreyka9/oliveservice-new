<?php

class ModelPack extends BaseModel
{
    protected string $table = 'packs';
    protected string $primaryKey = 'id_pack';
    protected ?string $statusField = 'statut_pack';
    protected ?string $createdAtField = 'created_at_pack';

    public function getPackDetails(int $id): array
    {
        try {
            $sql = "
                SELECT p.*, 
                       c.libelle_categorie_pack,
                       c.image_categorie_pack,
                       s.libelle_session,
                       s.image_session,
                       s.nombre_jour_session,
                       s.date_debut_session,
                       s.date_fin_session,
                       z.libelle_zone,
                       a.libelle_annee,
                       e.libelle_etablissement,
                       u.nom_user, u.prenom_user
                FROM packs p
                LEFT JOIN categorie_packs c ON c.code_categorie_pack = p.categorie_pack_code
                LEFT JOIN sessions s ON s.code_session = p.session_code AND s.etablissement_code = p.etablissement_code AND s.zone_code = p.zone_code AND s.annee_code = p.annee_code
                LEFT JOIN zones z ON z.code_zone = p.zone_code
                LEFT JOIN annees a ON a.code_annee = p.annee_code
                LEFT JOIN etablissements e ON e.code_etablissement = p.etablissement_code
                LEFT JOIN users u ON u.code_user = p.user_code
                WHERE p.id_pack = ?
            ";
            $params = [$id];
            $conds = [];
            Context::applyTripleFilter('p', $conds, $params, false);
            if (!empty($conds)) $sql .= " AND " . implode(' AND ', $conds);

            $stmt = $this->getCon()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("ModelPack::getPackDetails error: " . $e->getMessage());
            return [];
        }
    }

    public function getArticles(string $packCode): array
    {
        try {
            $sql = "
                SELECT pa.*, a.libelle_article, a.description_article, a.code_article
                FROM pack_articles pa
                LEFT JOIN articles a ON a.code_article = pa.article_code
                WHERE pa.pack_code = ?
            ";
            $params = [$packCode];
            $conds = [];
            Context::applyTripleFilter('pa', $conds, $params, false);
            if (!empty($conds)) $sql .= " AND " . implode(' AND ', $conds);

            $stmt = $this->getCon()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("ModelPack::getArticles error: " . $e->getMessage());
            return [];
        }
    }

    public function syncArticles(string $packCode, array $articlesData, ?string $anneeCode = null, ?string $etabCode = null, ?string $zoneCode = null): bool
    {
        try {
            $this->getCon()->beginTransaction();
            
            $annee = !empty($anneeCode) ? $anneeCode : Context::annee();
            $etab = !empty($etabCode) ? $etabCode : Context::etablissement();
            $zone = !empty($zoneCode) ? $zoneCode : Context::zone();

            if (empty($annee) || empty($etab) || empty($zone)) {
                throw new Exception("Erreur de synchronisation des articles du pack : l'année d'activité, l'établissement et la zone commerciale sont obligatoires.");
            }

            // Purger les anciens articles du pack
            $stmtDel = $this->getCon()->prepare("DELETE FROM pack_articles WHERE pack_code = ?");
            $stmtDel->execute([$packCode]);

            // Réinsérer les nouveaux articles
            $stmtIns = $this->getCon()->prepare("
                INSERT INTO pack_articles (pack_code, article_code, quantite_article, annee_code, etablissement_code, zone_code, created_at_pack_article)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $now = date('Y-m-d H:i:s');
            foreach ($articlesData as $item) {
                if (!empty($item['article_code']) && !empty($item['quantite_article'])) {
                    $stmtIns->execute([
                        $packCode,
                        $item['article_code'],
                        (int)$item['quantite_article'],
                        $annee,
                        $etab,
                        $zone,
                        $now
                    ]);
                }
            }

            $this->getCon()->commit();
            return true;
        } catch (Exception $e) {
            if ($this->getCon()->inTransaction()) {
                $this->getCon()->rollBack();
            }
            error_log("ModelPack::syncArticles error: " . $e->getMessage());
            return false;
        }
    }
}
