<?php if (!empty($liste_personnes)): ?>
<table border=1 >
<?php foreach ($personnes_principales as $id_personne => $a_parente): ?> 
<?php list($id_pere,$id_mere,$id_ancien_conjoint,$id_conjoint)= $a_parente;
if (array_key_exists($id_personne,$liste_personnes)):
    $personne=$liste_personnes[$id_personne];  
?>      
<tr>
<td><?= esc($personne->sexe) ?></td> 
<td><?= esc($personne->nom) ?></td>    
<td><?= esc($personne->prenom) ?></td> 
<td><?= esc($personne->type_presence) ?></td> 
<?php
    if ($id_pere!=null and array_key_exists($id_pere,$liste_personnes))
    {
        $o_pere=$liste_personnes[$id_pere];
        $st_pere= esc($o_pere->prenom).' '.esc($o_pere->nom);
    }
    if ($id_mere!=null and array_key_exists($id_mere,$liste_personnes))
    {
        $o_mere=$liste_personnes[$id_mere];
        $st_mere= esc($o_mere->prenom).' '.esc($o_mere->nom);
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
    $cmt_parente='';
    if ($id_pere!=null || $id_mere!=null)
    {
        
        if ($id_pere!=null && $id_mere!=null)
            $st_parents= $st_pere."et de ".$st_mere;
        else if ($id_pere!=null)
            $st_parents= $st_pere;
        else if ($id_mere!=null)
            $st_parents= $st_mere;
        if ($personne->sexe=='M')
            $cmt_parente.=" Fils de $st_parents";
        else if ($personne->sexe=='F')
            $cmt_parente.=" Fille de $st_parents";
    }
?>
<td>Parents à afficher <?= $cmt_parente?></td>     
<td><?= esc($personne->parente) ?></td>
<?php endif ?>    
</tr>    
<?php endforeach ?>
</table>
<?php endif ?>

<?php if (!empty($source)): ?>

<table border=1 > 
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
<tr>
    <th>Transcription</th> 
    <td>
        <pre>
    <?= esc($transcription) ?>
    </pre>    
    </td>        
</tr>
</table>
<?php else: ?>
    Pas d'acte
<?php endif ?>