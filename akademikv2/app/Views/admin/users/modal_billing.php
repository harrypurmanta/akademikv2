<div class="form-group">
    <?php foreach ($billing as $item): ?>
        <div class="checkbox">
            <label>
                <input type="checkbox" 
                       name="billing_item_id[]" 
                       value="<?= $item->produk_item_id ?>"
                       <?= in_array($item->produk_item_id, $selected_ids) ? 'checked' : '' ?>>
                <?= $item->produk_item_nm ?>
            </label>
        </div>
    <?php endforeach; ?>
</div>

<div class="col-md-12">
    <button onclick="simpanBilling(<?= $user_id ?>)" class="btn btn-primary">
        Simpan
    </button>
</div>