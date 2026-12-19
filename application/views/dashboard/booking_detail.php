<div class="container">
    <div class="row">
        <div class="main_section">
            <!-- <div class="head_row"> -->
            <h2>
                <?= $bookingData['booking_name'] ?>
                <?= !empty($bookingData['booking_phone_number']) ? ' -' : ''; ?> <?= $bookingData['booking_phone_number'] ?>
            </h2>

            <? if ($userData['signup_type'] == 3) : ?> <!-- Admin user -->
                <a href="<?= base_url() . 'admin/booking/add/' . $bookingData['booking_id'] ?>" target="_blank" class="admin_edit">Edit Booking Details</a>
            <? endif; ?>

            <!-- </div> -->
            <div class="mb-4">

                <? if (!empty($bookingData['booking_package'])) : ?>
                    <h4 class="mb-3">Package Details</h4>
                    <p><?= $bookingData['booking_package'] ?></p>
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
                                <? if ($userData['signup_type'] == 3) : ?> <!-- Admin user -->
                                    <a href="<?= base_url() . 'admin/upload/add/' . $upload['upload_id'] ?>" target="_blank" class="edit_file">Edit</a>
                                <? endif; ?>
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
                                <? if ($userData['signup_type'] == 3) : ?> <!-- Admin user -->
                                    <a href="<?= base_url() . 'admin/upload/add/' . $upload['upload_id'] ?>" target="_blank" class="edit_file">Edit</a>
                                <? endif; ?>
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
                                <? if ($userData['signup_type'] == 3) : ?> <!-- Admin user -->
                                    <a href="<?= base_url() . 'admin/upload/add/' . $upload['upload_id'] ?>" target="_blank" class="edit_file">Edit</a>
                                <? endif; ?>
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