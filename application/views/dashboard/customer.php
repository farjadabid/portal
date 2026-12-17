<? foreach ($customerData as $customer) : ?>

    <?= $customer['customer_name']  ?>

    <h4 class="mb-3">Flight Documents / Details</h4>

    <? foreach ($uploadData as $upload) : ?>

        <!-- Check if the upload belongs to the customer and is in the correct category -->
        <? if ($upload['upload_customer_id'] == $customer['customer_id']) : ?>
            <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank">
                <p><?= $upload['upload_name'] ?></p>
            </a>
        <? endif; ?>

    <? endforeach; ?>

<? endforeach; ?>