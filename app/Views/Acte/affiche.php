
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<body>
    <div class="container">
<?php if (!empty($source)): ?>

<table class="table">
<tr>
        <th>Source</th>
    <td>
    <?= esc($source) ?>
    </td>
</tr>
<tr>
        <th>Date</th>
    <td>
    <?= esc($date) ?>
    </td>
</tr>
<tr>
    <th>Date Rep </th>    
    <td>
    <?= esc($date_rep) ?>
    </td>
</tr>
<tr>
    <th>Type Acte</th>    
    <td>
    <?= esc($type_acte) ?>
    </td>
</tr>
<tr>
    <th>Nom Notaire</th>
    <td>
    <?= esc($nom_notaire) ?>
    </td>
</tr>
<tr>
    <th>Paroisse Notaire</th>
    <td>
    <?= esc($paroisse_notaire) ?>
    </td> 
</tr>
<tr>
    <th>Cote</th>     
    <td>
    <?= esc($cote) ?>
    </td>
</tr>
<tr> 
    <th>Paroisse Signature</th>    
    <td>
    <?= esc($paroisse_signature) ?>
    </td>
</tr>
<tr>
    <th>Date enregistrement</th>     
    <td>
    <?= esc($date_enregistrement) ?>
    </td>
</tr>
<tr>
    <th>Date rep enregistrement</th>     
    <td>
    <?= esc($date_rep_enregistrement) ?>
    </td>
</tr>
<tr>
    <th>Paroisse enregistrement</th>     
    <td>
    <?= esc($paroisse_enregistrement) ?>
    </td>
</tr>
<tr>
    <th>Commentaires</th>    
    <td>
    <?= esc($commentaires) ?>
    </td>
</tr>
<tr>
    <th>Date Modif</th>
    <td>
    <?= esc($date_modification) ?>
    </td>
</tr>
<tr>
    <th>Nom Releveur</th>
    <td>
    <?= esc($nom_releveur) ?>
    </td>
</tr>
<tr>
    <th>Prenom Releveur</th>
    <td>
    <?= esc($prenom_releveur) ?>
    </td>
</tr>
<?php if (!empty($liste_personnes)): ?>
<table class="table" >
<thead>    
<tr>
<th>Sexe</th>
<th>Nom</th>
<th>Prénom</th>
<th>Surnom</th>
<th>Qualité</th>
<th>Profession</th>
<th>Paroisse d'origine</th>
<th>Paroisse de résidence</th>
<th>Commentaires</th>
</tr>
</thead>
</tbody>       
<?php foreach ($personnes_principales as $id_personne => $a_parente): ?> 
<?php list($id_pere,$id_mere,$id_ancien_conjoint,$id_conjoint)= $a_parente;
if (array_key_exists($id_personne,$liste_personnes)):
    $personne=$liste_personnes[$id_personne];  
?>      
<tr>
<td><?= esc($personne->sexe) ?></td> 
<td><?= esc($personne->nom) ?></td>    
<td><?= esc($personne->prenom) ?></td> 
<td><?= esc($personne->surnom) ?></td> 
<td><?= esc($personne->type_presence) ?></td>
<td><?= esc($personne->profession) ?></td>  
<td><?= esc($personne->origine) ?></td>
<td><?= esc($personne->residence) ?></td>
<?php
    if ($id_pere!=null and array_key_exists($id_pere,$liste_personnes))
    {
        $o_pere=$liste_personnes[$id_pere];
        $st_pere= esc($o_pere->prenom).' '.esc($o_pere->nom).' '.esc($o_pere->surnom);
        if ($o_pere->decede==1) 
            $st_pere.='&dagger;';
        $st_pere.=' ('.esc($o_pere->type_presence).')';
        if ($o_pere->profession!='')
            $st_pere.=' ,'.esc($o_pere->profession);
        if ($o_pere->origine!='')
            $st_pere.=' , Originaire de '.esc($o_pere->origine);
        if ($o_pere->residence!='')
            $st_pere.=' , Demeurant à '.esc($o_pere->residence);
        if ($o_pere->commentaires!='')
            $st_pere.=' ,'.esc($o_pere->commentaires);
         
    }
    if ($id_mere!=null and array_key_exists($id_mere,$liste_personnes))
    {
        $o_mere=$liste_personnes[$id_mere];
        $st_mere= esc($o_mere->prenom).' '.esc($o_mere->nom).' '.esc($o_mere->surnom);
         if ($o_mere->decede==1) 
            $st_mere.='&dagger;';
        $st_mere.=' ('.esc($o_mere->type_presence).')';
        if ($o_mere->profession!='')
            $st_mere.=' ,'.esc($o_mere->profession);
        if ($o_mere->origine!='')
            $st_mere.=' , Originaire de '.esc($o_mere->origine);
        if ($o_mere->residence!='')
            $st_mere.=' , Demeurant à '.esc($o_mere->residence);
        if ($o_mere->commentaires!='')
            $st_mere.=' ,'.esc($o_mere->commentaires);
    }
    if ($id_ancien_conjoint!=null and array_key_exists($id_ancien_conjoint,$liste_personnes))
    {
        $o_ancien_conjoint=$liste_personnes[$id_ancien_conjoint];
        $st_ancien_conjoint= esc($o_ancien_conjoint->prenom).' '.esc($o_ancien_conjoint->nom);
    }
    if ($id_conjoint!=null and array_key_exists($id_conjoint,$liste_personnes))
    {
        $o_conjoint=$liste_personnes[$id_conjoint];
        $st_conjoint= esc($o_conjoint->prenom).' '.esc($o_conjoint->nom);
    }
    $st_cmt_parente='';
    if ($id_pere!=null || $id_mere!=null)
    {
        if ($id_pere!=null && $id_mere!=null)
            $st_parents= $st_pere." et de ".$st_mere;
        else if ($id_pere!=null)
            $st_parents= $st_pere;
        else if ($id_mere!=null)
            $st_parents= $st_mere;
        if ($personne->sexe=='M')
            $st_cmt_parente.=" Fils de $st_parents";
        else if ($personne->sexe=='F')
            $st_cmt_parente.=" Fille de $st_parents";
    }
    if ($id_ancien_conjoint!=null)
    {   
        $libelle_ancien_conjoint='';
        if ($personne->sexe=='M')
            $libelle_ancien_conjoint= 'Veuf de '. $st_ancien_conjoint;
        else if ($personne->sexe=='F')
            $libelle_ancien_conjoint= 'Veuve de '. $st_ancien_conjoint;
        if ($st_cmt_parente!='')
            $st_cmt_parente='<br>'.$libelle_ancien_conjoint;
        else
            $st_cmt_parente='<br>'.$libelle_ancien_conjoint;
    }
    if ($personne->id_type_parente!=null)
    {
        $parent=$liste_personnes[$personne->id_parent];
        $st_cmt_parente .= esc($personne->parente). ' de ';
        $st_cmt_parente .= esc($parent->prenom).' '.esc($parent->nom);
    }
?>
<td><?= esc($personne->commentaires) ?><br><?= $st_cmt_parente?></td>     
<?php endif ?>    
</tr>    
<?php endforeach ?>
</tbody> 
</table>
<?php endif ?>
</table>
<?php if (!empty($liste_paroisses)): ?>
<table class="table">
<tr>
<th>Paroisse</th>
</tr>
<?php foreach ($liste_paroisses as $paroisse): ?>
<tr>
<td><?= esc($paroisse->paroisse) ?></td>
</tr>    
<?php endforeach ?>
<?php endif ?>    
Transcription:
<textarea cols=200 rows=100>

<?= esc($transcription) ?>
</textarea>
<?php else: ?>
    Pas d'acte
<?php endif ?>
</div>
</body>