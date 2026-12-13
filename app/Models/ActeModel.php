<?php

namespace App\Models;

use CodeIgniter\Model;

class ActeModel extends Model
{
    protected $table = 'acte';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = ['id', 'id_source_acte','id_notaire','id_type_acte','id_releveur','id_paroisse_signature','id_reference_autre_acte','date','date_rep','date_enregistrement','date_rep_enregistrement','id_paroisse_enregistrement','cote','resume','transcription','url','date_creation','date_modification','commentaires'];
    protected $afterFind = ['date_formatee'];

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    protected function date_formatee(array $data): array
    {
        print('date_formatee');
        if (! isset($data['data']['date'])) {
            return $data;
        }
        $date_acte = new DateTimeImmutable($data['data']['date']);
        $data['data']['date'] = $date_acte->format('d/m/Y');
        return $data;
    }

    /**
     * @param false|string $slug
     *
     * @return array|null
     */
    public function getActes($slug = false)
    {
        if ($slug === false) {
            return $this->findAll();
        }

        return $this->where(['slug' => $slug])->first();
    }
}

?>