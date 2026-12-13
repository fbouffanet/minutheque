<?php

namespace App\Controllers;
use App\Models\ActeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Acte extends BaseController
{
    public function migrate(): string
    {
        $ga_mois_revolutionnaires       = array(                          
            1=> 'Vendémiaire',                 
            2=> 'Brumaire',                    
            3=> 'Frimaire',                    
            4=> 'Nivôse',                      
            5=> 'Pluviôse',                    
            6=> 'Ventôse',                     
            7=> 'Germinal',                    
            8=> 'Floréal',                     
            9=> 'Prairial',                    
            10=> 'Messidor',                   
            11=> 'Thermidor',                  
            12=> 'Fructidor',
            13=> 'Complémentaires'                   
           );

        $ga_mois_revolutionnaires_nimegue       = array(                          
            1=> 'Vend',                 
            2=> 'Brum',                   
            3=> 'Frim',                    
            4=> 'Nivo',                     
            5=> 'Pluv',                    
            6=> 'Vent',                     
            7=> 'Germ',                    
            8=> 'Flor',                    
            9=> 'Prai',                   
            10=> 'Mess',                  
            11=> 'Ther',                  
            12=> 'Fruc',
            13=> 'Comp',                  
           );                               
        
        $ga_annees_revolutionnaires      = array(                            
            2 =>'An II',                       
            3=>'An III',                      
            4=>'An IV',                       
            5=>'An V',                        
            6=>'An VI',                       
            7=>'An VII',                      
            8=>'An VIII',                     
            9=>'An IX',                       
            10=>'An X',                       
            11=>'An XI',                      
            12=>'An XII',                     
            13=>'An XIII',                    
            14=>'An XIV'                      
            );
        $gst_rep_textes = 'S:\Documents\Genealogie\GeneaPHP5\Actes';
        $ancienne_bd = \Config\Database::connect('ancien_genea');       
        $query   = $ancienne_bd->query('select idf_acte,date,jour_rep,mois_rep,annee_rep,fete_rep,idf_type_acte,idf_notaire,date_enregistrement,jour_rep_enregistrement,mois_rep_enregistrement,annee_rep_enregistrement,fete_rep_enregistrement,idf_paroisse_enregistrement,cote,idf_paroisse_signature,commentaires,date_modification,idf_redacteur from actes');
        $results = $query->getResult();
        $ancienne_bd->close();
        $a_actes= array();
        foreach ($results as $row) {
            list($i_annee,$i_mois,$i_jour)=preg_split('/\-/',$row->date);
            list($i_annee_enr,$i_mois_enr,$i_jour_enr)=preg_split('/\-/',$row->date_enregistrement);
            if ($row->mois_rep!=0)
                $st_date_rep =sprintf("%02d/%s/%02d",$row->jour_rep,$ga_mois_revolutionnaires_nimegue[$row->mois_rep],$row->annee_rep_enregistrement);
            else
                $st_date_rep ='';
            if ($row->mois_rep_enregistrement!=0)
                $st_date_rep_enregistrement =sprintf("%02d/%s/%02d",$row->jour_rep_enregistrement,$ga_mois_revolutionnaires_nimegue[$row->mois_rep_enregistrement],$row->annee_rep_enregistrement);
            else
                $st_date_rep_enregistrement ='';
            $i_id_paroisse_signature = $row->idf_paroisse_signature != 0 ? $row->idf_paroisse_signature: null;
            $i_id_paroisse_enregistrement = $row->idf_paroisse_enregistrement != 0 ? $row->idf_paroisse_enregistrement: null;
            $st_nom_fichier = $gst_rep_textes.DIRECTORY_SEPARATOR."$row->idf_acte.txt";
            if (file_exists($st_nom_fichier))
            {
                $st_transcription = file_get_contents($st_nom_fichier);
            }
            else
            {
                $st_transcription= '';
            }
            $a_actes[$row->idf_acte]=array($row->date,$st_date_rep,$row->date_enregistrement,$st_date_rep_enregistrement,$i_id_paroisse_enregistrement,$row->idf_type_acte,$row->idf_notaire,$row->cote,$i_id_paroisse_signature,$row->commentaires,$row->date_modification,$row->idf_redacteur,mb_convert_encoding($st_transcription, "UTF-8","Windows-1252"));
        }

        $nouvelle_bd = \Config\Database::connect();  
        $model = model(ActeModel::class);

        foreach ($a_actes as $idf_acte => $a_row)
        {
            list($st_date,$st_date_rep,$st_date_enregistrement,$st_date_rep_enregistrement,$i_idf_paroisse_enregistrement,$i_idf_type_acte,$i_idf_notaire,$st_cote,$i_idf_paroisse_signature,$st_commentaires,$st_date_modification,$i_idf_redacteur,$st_transcription)=$a_row;
            
            $data_insert = [
                'id' => $idf_acte,
                'id_source_acte'  => 1,
                'id_notaire'=> $i_idf_notaire,
                'id_type_acte'=> $i_idf_type_acte,
                'id_releveur'=> $i_idf_redacteur,
                'id_paroisse_signature'=>$i_idf_paroisse_signature,
                'date' => $st_date,
                'date_rep' => $st_date_rep,
                'date_enregistrement' => $st_date_enregistrement,
                'date_rep_enregistrement' => $st_date_rep_enregistrement,
                'id_paroisse_enregistrement' => $i_idf_paroisse_enregistrement,
                'cote'=> $st_cote,
                'commentaires'=>$st_commentaires,
                'date_creation'=>$st_date_modification,
                'date_modification'=>$st_date_modification,
                'transcription'=>$st_transcription
            ];
            $model->insert($data_insert);
        }
        
        $data = [
            'liste_actes' => $a_actes,
        ];

        $nouvelle_bd->close();
        return view('acte',$data);
    }

    public function affiche(int $id): string
    {
        $nouvelle_bd = \Config\Database::connect();  
        $infos_acte=array();
        $builder = $nouvelle_bd->table('acte');
        //$builder->select('source_acte.nom as source,notaire.nom as nom_notaire,paroisse_notaire.nom as paroisse_notaire,releveur.nom as nom_releveur,releveur.prenom as prenom_releveur,type_acte.nom as type_acte,DATE_FORMAT(date,"%e/%c/%Y") as date,DATE_FORMAT(date_rep,"%e/%c/%Y") as date_rep,cote,p_signature.nom as paroisse_signature,date_enregistrement,date_rep_enregistrement,p_enregistrement.nom as paroisse_enregistrement,commentaires,transcription,DATE_FORMAT(date_creation,"%e/%c/%Y") as date_creation,DATE_FORMAT(date_modification,"%e/%c/%Y") as date_modification');
        $builder->select('source_acte.nom as source,notaire.nom as nom_notaire,paroisse_notaire.nom as paroisse_notaire,releveur.nom as nom_releveur,releveur.prenom as prenom_releveur,type_acte.nom as type_acte,date,date_rep,cote,p_signature.nom as paroisse_signature,date_enregistrement,date_rep_enregistrement,p_enregistrement.nom as paroisse_enregistrement,commentaires,transcription,date_creation,date_modification');
        $builder->join('releveur', 'releveur.id = acte.id_releveur');
        $builder->join('source_acte', 'source_acte.id = acte.id_source_acte');
        $builder->join('type_acte', 'type_acte.id = acte.id_type_acte',);
        $builder->join('source_acte sa', 'sa.id = acte.id_source_acte');
        $builder->join('paroisse p_enregistrement', 'p_enregistrement.id = acte.id_paroisse_enregistrement','left');
        $builder->join('paroisse p_signature', 'p_signature.id = acte.id_paroisse_signature','left');
        $builder->join('notaire', 'notaire.id = acte.id_notaire');
        $builder->join('paroisse paroisse_notaire', 'paroisse_notaire.id = notaire.id_paroisse');
        $builder->where('acte.id =', $id);
        $query_acte = $builder->get();    
        $infos_acte = $query_acte->getRow();

        $infos_personnes=array();  
        $builder = $nouvelle_bd->table('personne');
        $builder->select('personne.id,personne.sexe,personne.nom as nom,personne.prenom as prenom,personne.surnom as surnom,type_comparution.nom as type_presence,profession.nom as profession,paroisse_origine.nom as origine,paroisse_residence.nom as residence,personne.commentaires,personne.decede, tp.nom as parente,rp.id_parent as id_parent,rp.id_type_parente');
        $builder->join('type_comparution', 'type_comparution.id = personne.id_type_comparution');
        $builder->join('profession', 'profession.id = personne.id_profession','left');
        $builder->join('paroisse paroisse_origine', 'paroisse_origine.id = personne.id_paroisse_origine','left');
        $builder->join('paroisse paroisse_residence', 'paroisse_residence.id = personne.id_paroisse_residence','left');
        $builder->join('relation_parente rp', 'personne.id = rp.id_personne ','left');
        $builder->join('type_parente tp', 'rp.id_type_parente =tp.id','left');
        $builder->where('id_acte =', $id);
        $query_personne=$builder->get();
        $liste_personnes = $query_personne->getResult();
        $a_personnes_principales =array();
        foreach ($liste_personnes as $personne)
        {         
            if ($personne->id_type_parente==1)
            {
                //  conjoint  
                if (array_key_exists($personne->id_parent,$a_personnes_principales))
                {
                    list($id_pere,$id_mere,$id_ancient_conjoint,$id_conjoint)=$a_personnes_principales[$personne->id_parent];
                    $a_personnes_principales[$personne->id_parent]=array($personne->id,$id_mere,$id_ancient_conjoint,$id_conjoint);
                } 
                else
                {
                    $a_personnes_principales[$personne->id_parent]=array(null,null,null,$personne->id);
                }
                if (array_key_exists($personne->id,$a_personnes_principales))
                    unset($a_personnes_principales[$personne->id]);
            }
            else if ($personne->id_type_parente==3)
            {
                //  père  
                if (array_key_exists($personne->id_parent,$a_personnes_principales))
                {
                    list($id_pere,$id_mere,$id_ancient_conjoint,$id_conjoint)=$a_personnes_principales[$personne->id_parent];
                    $a_personnes_principales[$personne->id_parent]=array($personne->id,$id_mere,$id_ancient_conjoint,$id_conjoint);
                } 
                else
                {
                     $a_personnes_principales[$personne->id_parent]=array($personne->id,null,null,null);
                }
                if (array_key_exists($personne->id,$a_personnes_principales))
                    unset($a_personnes_principales[$personne->id]);
            }
            else if ($personne->id_type_parente==4)
            {
                //  mère  
                if (array_key_exists($personne->id_parent,$a_personnes_principales))
                {
                    list($id_pere,$id_mere,$id_ancient_conjoint,$id_conjoint)=$a_personnes_principales[$personne->id_parent];
                    $a_personnes_principales[$personne->id_parent]=array($id_pere,$personne->id,$id_ancient_conjoint,$id_conjoint);
                } 
                else
                {
                     $a_personnes_principales[$personne->id_parent]=array(null,$personne->id,null,null);
                }
                if (array_key_exists($personne->id,$a_personnes_principales))
                    unset($a_personnes_principales[$personne->id]);
            }
            else if ($personne->id_type_parente==2)
            {
                //  ancient conjoint  
                if (array_key_exists($personne->id_parent,$a_personnes_principales))
                {
                    list($id_pere,$id_mere,$id_ancient_conjoint,$id_conjoint)=$a_personnes_principales[$personne->id_parent];
                    $a_personnes_principales[$personne->id_parent]=array($id_pere,$id_mere,$personne->id,$id_conjoint);
                } 
                else
                {
                    $a_personnes_principales[$personne->id_parent]=array(null,null,$personne->id,null);
                }
                if (array_key_exists($personne->id,$a_personnes_principales))
                    unset($a_personnes_principales[$personne->id]);
            }
            else
                $a_personnes_principales[$personne->id]=array(null,null,null,null);
        }
        $nouvelle_bd->close();
        $liste_indexee_personnes=array();
        foreach ($liste_personnes as $personne)
        {
            $liste_indexee_personnes[$personne->id]=$personne;
        }
        $builder = $nouvelle_bd->table('paroisses_acte');
        $builder->select('paroisse.nom as paroisse');
        $builder->join('paroisse', 'paroisses_acte.id_paroisse = paroisse.id','left');
        $builder->where('paroisses_acte.id_acte =', $id);
        $builder->orderBy('paroisse', 'ASC');
        $builder->distinct();
        $query_paroisses=$builder->get();
        $liste_paroisses = $query_paroisses->getResult();
        $data = [
            'source'=> $infos_acte->source,
            'nom_notaire'=> $infos_acte->nom_notaire,
            'paroisse_notaire'=> $infos_acte->paroisse_notaire,
            'nom_releveur'=> $infos_acte->nom_releveur,
            'prenom_releveur'=> $infos_acte->prenom_releveur,
            'type_acte'=> $infos_acte->type_acte,
            'date'=> $infos_acte->date,
            'date_rep'=> $infos_acte->date_rep,
            'cote'=> $infos_acte->cote,
            'paroisse_signature'=> $infos_acte->paroisse_signature,
            'date_enregistrement'=> $infos_acte->date_enregistrement,
            'date_rep_enregistrement'=> $infos_acte->date_rep_enregistrement,
            'paroisse_enregistrement'=> $infos_acte->paroisse_enregistrement,
            'date_creation'=> $infos_acte->date_creation,
            'date_modification'=> $infos_acte->date_modification,
            'commentaires'=> $infos_acte->commentaires,
            'transcription'=> $infos_acte->transcription,
            'liste_personnes'=> $liste_indexee_personnes,
            'personnes_principales' => $a_personnes_principales,
            'liste_paroisses'=>$liste_paroisses
        ];
        return view('Acte/affiche',$data);
    }

    public function recherche(): string
    {
        $bd = \Config\Database::connect();
        
        $builder = $bd->table('type_comparution');
        $builder->select('id,nom');
        $builder->orderBy('nom', 'ASC');
        $requete_type_comparution = $builder->get();    
        $liste_types_comparution = $requete_type_comparution->getResult();
        $requete_type_comparution->freeResult(); 
        
        $builder = $bd->table('paroisse');
        $builder->select('id,nom');
        $builder->orderBy('nom', 'ASC');
        $requete_paroisse = $builder->get();    
        $liste_paroisses = $requete_paroisse->getResult();
        $requete_type_comparution->freeResult(); 

        $data = [
            'liste_types_comparution'=> $liste_types_comparution,
            'liste_paroisses'=>$liste_paroisses
        ];
        return view('Acte/recherche',$data);
    }
}