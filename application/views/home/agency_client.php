<div class="container">
    <div class="row">
        <input type="text" class="search_bar" id="searchInput" placeholder="Search Agency Name" onkeyup="filterCustomers()">
    </div>
    <div class="row">
        <div class="client_data">
            <? foreach ($agencyData as $agency): ?>
                <? foreach ($customerData as $key => $asset): ?>
                    <? if ($asset['customer_agency_id'] == $agency['agency_id']): ?>
                        <div class="col-12">
                            <div class="accordion" id="accordionExample<?= $key ?>">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?= $key ?>" aria-expanded="true" aria-controls="collapseOne">
                                            <?= $asset['customer_name'] ?>
                                        </button>
                                    </h2>
                                    <div id="collapseOne<?= $key ?>" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample<?= $key ?>">
                                        <div class="accordion-body click_to_copy">
                                            <div class="admin_edit">
                                                <a href="<?= base_url() . 'admin/customer/add/' . $asset['customer_id'] ?>" target="_blank">Edit Customer Details</a>
                                            </div>

                                            <!-- Package Details -->

                                            <? if (!empty($asset['customer_package'])) : ?>
                                                <h3 class="mb-5">Package Details <i class="fa-solid fa-bed" style="color: #74C0FC;"></i><i class="fa-solid fa-car" style="margin-left: 10px;"></i></h3>
                                                <p><?= $asset['customer_package'] ?></p>
                                            <? endif; ?>

                                            <!-- Package Details -->

                                            <!-- Vouchers, Visa & Flight Documents -->

                                            <? if (!empty($asset['customer_flight_details'])) : ?>
                                                <h3 class="my-5">Vouchers, Visa & Flight Documents <i class="fa-solid fa-plane-departure" style="color: #63E6BE; margin-left: 5px;"></i></h3>
                                                <? foreach ($clientVoucherVisas as $visa) : ?>
                                                    <? if ($visa['upload_customer_id'] == $asset['customer_id']) : ?>
                                                        <a href="<?= base_url() . $visa['upload_image_path'] . $visa['upload_file'] ?>" target="_blank">
                                                            <p>
                                                                <i class="fa-solid fa-file" style="color: #54aeff; margin-right: 5px;"></i>
                                                                <?= $visa['upload_name'] ?>
                                                            </p>
                                                        </a>
                                                    <? endif; ?>
                                                <? endforeach; ?>
                                                <p><?= $asset['customer_flight_details'] ?></p>
                                            <? endif; ?>

                                            <? foreach ($flightDocuments as $flight) : ?>
                                                <? if ($flight['upload_customer_id'] == $asset['customer_id']) : ?>
                                                    <a href="<?= base_url() . $flight['upload_image_path'] . $flight['upload_file'] ?>" target="_blank">
                                                        <p>
                                                            <i class="fa-solid fa-file" style="color: #54aeff; margin-right: 5px;"></i>
                                                            <?= $flight['upload_name'] ?>
                                                        </p>
                                                    </a>
                                                <? endif; ?>
                                            <? endforeach; ?>

                                            <!-- Vouchers, Visa & Flight Documents -->

                                            <!-- Client Documents: Passports, CNICs, Pictures etc -->

                                            <div class="passport_docs">
                                                <? if (!empty($clientDocumentsPassportsEtc['upload_customer_id'])) : ?>
                                                    <h3 class="my-5">Client Documents: Passports, CNICs, Pictures etc <i class="fa-solid fa-passport" style="color: #156f2c;"></i></h3>
                                                <? endif; ?>
                                                <? foreach ($clientDocumentsPassportsEtc as $passport) : ?>
                                                    <? if ($passport['upload_customer_id'] == $asset['customer_id']) : ?>
                                                        <a href="<?= base_url() . $passport['upload_image_path'] . $passport['upload_file'] ?>" target="_blank">
                                                            <p>
                                                                <i class="fa-solid fa-file" style="color: #54aeff; margin-right: 5px;"></i>
                                                                <?= $passport['upload_name'] ?>
                                                            </p>
                                                        </a>
                                                    <? endif; ?>
                                                <? endforeach; ?>
                                            </div>
                                            <!-- Client Documents: Passports, CNICs, Pictures etc -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <? endif; ?>
                <? endforeach; ?>
            <? endforeach; ?>
        </div>
    </div>
</div>

<script>
    function filterCustomers() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const accordions = document.querySelectorAll('.accordion-item');

        accordions.forEach(accordion => {
            const customerName = accordion.querySelector('.accordion-button').textContent.toLowerCase();
            const flightDetails = accordion.querySelector('.accordion-body').textContent.toLowerCase();
            const packageDetails = accordion.querySelector('.accordion-body').textContent.toLowerCase();

            if (customerName.includes(searchValue) || flightDetails.includes(searchValue) || packageDetails.includes(searchValue)) {
                accordion.style.display = ''; // show the accordion
            } else {
                accordion.style.display = 'none'; // hide the accordion
            }
        });
    }
</script>