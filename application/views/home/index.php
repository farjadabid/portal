<div class="container">
    <div class="row">
        <div class="main_section customer_list">
            <form action="<?= base_url('home/search_customers'); ?>" method="post">
                <input type="text" name="search" placeholder="Search customers..." required>
                <button type="submit">Search<i class="fa-solid fa-magnifying-glass" style="color: #fff;"></i></button>
            </form>
            <!-- <ul> -->
            <!-- </? foreach ($customerData as $customer) : ?> -->
            <!-- <li>
                        <a href="</?= base_url() . 'customer_detail/' . $customer['customer_unique_id'] ?>">
                            <p></?= $customer['customer_name'] ?></p>
                        </a>
                    </li> -->

            <table>
                <thead>
                    <tr>
                        <th>Start Date</th>
                        <th>Customer Name</th>
                    </tr>
                </thead>
                <tbody>
                    <? foreach ($customerData as $customer) : ?>
                        <tr>
                            <td><?= $customer['customer_start_date'] ?></td>
                            <td>
                                <a href="<?= base_url() . 'customer_detail/' . $customer['customer_unique_id'] ?>">
                                    <p>
                                        <?= $customer['customer_name'] ?>
                                    </p>
                                </a>
                            </td>
                        </tr>
                    <? endforeach; ?>
                </tbody>
            </table>

            <!-- </? endforeach; ?> -->
            <!-- </ul> -->
        </div>
    </div>
    <div class="row">
        <div class="customer_data d_none">
            <? foreach ($customerData as $key => $asset) : ?>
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
                                        <!-- </? if (!empty($clientDocumentsPassportsEtc['upload_customer_id'])) : ?> -->
                                        <h3 class="my-5">Client Documents: Passports, CNICs, Pictures etc <i class="fa-solid fa-passport" style="color: #156f2c;"></i></h3>
                                        <!-- </? endif ; ?> -->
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

                                    <!-- Hotels & HCNs -->

                                    <? if (!empty($asset['customer_hotel_hcn'])) : ?>
                                        <h3 class="my-5">Hotel HCN(s)<i class="fa-solid fa-hashtag" style="color: #B197FC; margin-left: 5px;"></i></h3>
                                        <p><?= $asset['customer_hotel_hcn'] ?></p>
                                    <? endif; ?>

                                    <!-- Hotels & HCNs -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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