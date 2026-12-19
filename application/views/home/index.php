<div class="container">
    <div class="row">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Booking Name</th>
                        <th scope="col">Hotel Name</th>
                        <th scope="col">Check-in Date</th>
                        <th scope="col">Check-out Date</th>
                        <th scope="col">Notes</th>
                        <th scope="col">Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <? foreach ($serviceData as $service) : ?>
                        <tr>
                            <td>
                                <? $bookingName = null; ?>
                                <? foreach ($bookingData as $booking) { ?>
                                    <? if ($booking['booking_id'] == $service['service_booking_id']) { ?>
                                        <? $bookingName = $booking['booking_name']; ?>
                                        <? break; ?>
                                    <? } ?>
                                <? } ?>
                                <?= $bookingName; ?>
                            </td>
                            <td><?= $service['service_name']; ?></td>
                            <td>
                                <?= !empty($service['service_start_date']) ? date('d-M-Y', strtotime($service['service_start_date'])) : ''; ?>
                            </td>
                              <td>
                                <?= !empty($service['service_end_date']) ? date('d-M-Y', strtotime($service['service_end_date'])) : ''; ?>
                            </td>
                            <td><?= $service['service_notes']; ?></td>
                            <td><a href="<?= base_url('admin/service/add/' . $service['service_id']) ?>" class="btn btn-sm btn-primary" target="_blank">Edit</a></td>
                        </tr>
                    <? endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>