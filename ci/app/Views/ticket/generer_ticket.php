<h2><?php echo $titre; ?></h2>

<?= session()->getFlashdata('error') ?>

<?php
echo form_open('/ticket/generer'); ?>
    <?= csrf_field() ?>
    <div class="d-flex flex-row justify-content-center">
        <div class="w-25">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Génération de ticket(s)</h4>
                    <div class="form-group">
                        <label for="nbtickets">Nombre de tickets : </label>
                        <select id="nbtickets" name="nbtickets" required>
                            <option value="" disabled selected>Sélectionnez un nombre</option>
                            <?php
                                for ($i=0; $i < 10; $i++) { 
                                    echo '<option value="' . ($i+1) . '">' . ($i+1) . '</option>';
                                }
                            ?>  
                        </select>
                        <br/>
                        <div class="d-flex flex-row justify-content-end">
                            <a class="btn btn-secondary m-1" href="<?= base_url() ?>index.php/ticket/lister">Annuler</a>
                            <input class="btn btn-primary m-1" type="submit" name="submit" value="Générer">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br/>
</form>