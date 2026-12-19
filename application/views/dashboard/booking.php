<? foreach ($bookingData as $booking) : ?>
    <li>
        <a href="<?= base_url() . 'dashboard/booking_detail/' . $booking['booking_unique_id'] ?>">
            <p><?= $booking['booking_name'] ?></p>
        </a>
    </li>
<? endforeach; ?>