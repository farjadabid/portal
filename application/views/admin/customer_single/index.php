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