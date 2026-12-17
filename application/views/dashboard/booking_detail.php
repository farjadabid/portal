<div class="container">
    <div class="row">
        <div class="main_section">
            <!-- <div class="head_row"> -->
            <h2>
                <?= $customerData['customer_name'] ?>
                <?= !empty($customerData['customer_phone_number']) ? ' -' : ''; ?> <?= $customerData['customer_phone_number'] ?>
            </h2>
            <? if ($this->userid > 0) : ?>
                <a href="<?= base_url() . 'admin/customer/add/' . $customerData['customer_id'] ?>" target="_blank" class="admin_edit">Edit Customer Details</a>
            <? endif; ?>
            <!-- </div> -->
            <div class="mb-4">

                <? if (!empty($customerData['customer_package'])) : ?>
                    <h4 class="mb-3">Package Details</h4>
                    <p><?= $customerData['customer_package'] ?></p>
                <? endif; ?>

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 1) : ?>
                        <h4 class="mb-3">Package Documents</h4>
                        <? break; ?>
                    <? endif; ?>
                <? endforeach; ?>

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 1) : ?>
                        <div class="dashboard_single_file">
                            <p><?= $upload['upload_name'] ?></p>
                            <div class="file_buttons">
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank" class="view_file">
                                    <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                                    View
                                </a>
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>"
                                    download="<?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?>" style="margin-left: 10px;" class="download_file">
                                    Download
                                    <!-- </?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?> -->
                                </a>
                            </div>
                        </div>
                    <? endif; ?>
                <? endforeach; ?>

            </div>

            <div class="mb-4">

                <? if (!empty($customerData['customer_flight_details'])) : ?>
                    <h4 class="mb-3">Flight Details</h4>
                    <p><?= $customerData['customer_flight_details'] ?></p>
                <? endif; ?>

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 2) : ?>
                        <h4 class="mb-3">Flight Documents</h4>
                        <? break; ?>
                    <? endif; ?>
                <? endforeach; ?>

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 2) : ?>
                        <div class="dashboard_single_file">
                            <p><?= $upload['upload_name'] ?></p>
                            <div class="file_buttons">
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank" class="view_file">
                                    <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                                    View
                                </a>
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>"
                                    download="<?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?>" style="margin-left: 10px;" class="download_file">
                                    Download
                                    <!-- </?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?> -->
                                </a>
                            </div>
                        </div>
                    <? endif; ?>
                <? endforeach; ?>

            </div>

            <div class="mb-4">

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 3) : ?>
                        <h4 class="mb-3">Customer Documents</h4>
                        <? break; ?>
                    <? endif; ?>
                <? endforeach; ?>

                <? foreach ($uploadData as $upload) : ?>
                    <? if ($upload['upload_category_id'] == 3) : ?>
                        <div class="dashboard_single_file">
                            <p><?= $upload['upload_name'] ?></p>
                            <div class="file_buttons">
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank" class="view_file">
                                    <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                                    View
                                </a>
                                <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>"
                                    download="<?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?>" style="margin-left: 10px;" class="download_file">
                                    Download
                                    <!-- </?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?> -->
                                </a>
                            </div>
                        </div>
                    <? endif; ?>
                <? endforeach; ?>

            </div>

            <div class="mb-4">

                <? if (!empty($customerData['customer_hotel_hcn'])) : ?>
                    <h4 class="mb-3">Hotel HCNs</h4>
                    <p><?= $customerData['customer_hotel_hcn'] ?></p>
                <? endif; ?>

            </div>

            <? if ($this->userid > 0) : ?>

                <div class="mb-4">

                    <? foreach ($uploadData as $upload) : ?>
                        <? if ($upload['upload_category_id'] == 4) : ?>
                            <h4 class="mb-3">Vendor Documents</h4>
                            <? break; ?>
                        <? endif; ?>
                    <? endforeach; ?>

                    <? foreach ($uploadData as $upload) : ?>
                        <? if ($upload['upload_category_id'] == 4) : ?>
                            <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" target="_blank">
                                <i class="fa-solid fa-file" style="margin-left: 10px;"></i>
                                <p><?= $upload['upload_name'] ?></p>
                            </a>
                            <a href="<?= base_url() . $upload['upload_image_path'] . $upload['upload_file'] ?>" download="<?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?>" style="margin-left: 10px;">
                                Download <?= htmlspecialchars($upload['download_name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <? endif; ?>
                    <? endforeach; ?>

                </div>

            <? endif; ?>

        </div>
    </div>
</div>