<? global $config; ?>

<!-- <style>

    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,100..700;1,100..700&display=swap');

    body {
        color: #000;
        font-family: IBM Plex Sans, Roboto, 'inherit';
        font-size: 1em;
        -webkit-font-smoothing: antialiased;
        line-height: 1.5;
        background: #FFF1E0;
    }

    .navbar-content {
        display: none;
    }

    </style> -->

<a href="<?= base_url() . 'customer_detail/' . $customerData['customer_unique_id'] ?>" target="_blank">
Share Link
</a>

<p><?= $customerData['customer_name'] ?></p>

<h4 class="mb-3">Vendor Documents</h4>

                <? foreach ($uploadData as $upload) : ?>

                    <!-- Check if the upload belongs to the customer and is in the correct category -->
                    <? if ($upload['upload_category_id'] == 6 && $upload['upload_customer_id'] == $customerData['customer_id']) : ?>
                        <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank">
                            <p><?= $upload['upload_name'] ?></p>
                        </a>
                    <? endif; ?>

                <? endforeach; ?>

                <h4 class="mb-3">Flight Documents / Details</h4>

            <? foreach ($uploadData as $upload) : ?>

                <!-- Check if the upload belongs to the customer and is in the correct category -->
                <? if ($upload['upload_category_id'] == 1 && $upload['upload_customer_id'] == $customerData['customer_id']) : ?>
                    <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank">
                        <p><?= $upload['upload_name'] ?></p>
                    </a>
                <? endif; ?>

            <? endforeach; ?>