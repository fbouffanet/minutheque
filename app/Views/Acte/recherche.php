
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<body>
    <div class="container">
        <?php if (!empty($liste_types_comparution)): ?>
            <select name=id_type_comparution id=id_type_comparution>
            <?php foreach ($liste_types_comparution as $type_comparution): ?>
                <option value="<?= esc($type_comparution->id) ?>"><?= esc($type_comparution->nom)?></option>   
            <?php endforeach ?>
            </select>
        <?php endif ?>
        <?php if (!empty($liste_paroisses)): ?>
            <select name=id_paroisse id=id_paroisse>
            <?php foreach ($liste_paroisses as $paroisse): ?>
                <option value="<?= esc($paroisse->id) ?>"><?= esc($paroisse->nom)?></option>   
            <?php endforeach ?>
            </select>
        <?php endif ?>   
    </div>
</body>