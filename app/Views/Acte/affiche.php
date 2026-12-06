<?php if (!empty($liste_personnes)): ?>
<table border=1 >
<?php foreach ($liste_personnes as $id_personne => $personne): ?> 
<?php if (!array_key_exists($personne->id,$personnes_a_masquer)): ?>      
<tr>
<td><?= esc($personne->sexe) ?></td> 
<td><?= esc($personne->nom) ?></td>    
<td><?= esc($personne->prenom) ?></td> 
<td><?= esc($personne->type_presence) ?></td> 
<?php if (array_key_exists($personne->id,$parente_personnes)): ?>
<?php list($id_pere,$id_mere,$id_ancien_conjoint)=$parente_personnes[$personne->id]; 
    //if (array_key_exists($id_pere,))
?>    
<td>Parents à afficher <?= $id_pere?> <?= $id_mere?> <?= $id_ancien_conjoint?></td>     
<?php endif ?>    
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