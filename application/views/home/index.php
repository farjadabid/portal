<? foreach ($serviceData as $service) { ?>
    <div class="service-item">
        <h3><?=  $service['service_name']; ?></h3>
        <p><?= $service['service_description']; ?></p>
        <p><?= $service['service_booking_id']; ?></p>
    </div>
<? } ?>