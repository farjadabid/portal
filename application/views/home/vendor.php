<div class="container">
    <div class="row">
        <div class="main_section">
            
            <h3 class="mt-4">Baku</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 1) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Bali</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 2) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Doha</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 3) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Dubai</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 4) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Malaysia</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 5) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Thailand</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 6) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
            
            <h3 class="mt-4">Turkey</h3>
            <? foreach ($vendorFiles as $file) : ?>
                <? if ($file['vendor_file_country_id'] == 7) : ?>
                    <a href="<?= base_url() . $file['vendor_file_image_path'] . $file['vendor_file_upload'] ?>" target="_blank">
                        <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                        <p><?= $file['vendor_file_name'] ?></p>
                    </a>
                <? endif; ?>
            <? endforeach; ?>
        </div>
    </div>
</div>