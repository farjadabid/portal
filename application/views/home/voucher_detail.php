<style>
  }

  .voucher {
    border: 2px solid #000;
    padding: 20px;
    width: 400px;
  }

  .voucher h2 {
    text-align: center;
    margin-bottom: 20px;
  }

  .voucher p {
    margin: 8px 0;
  }

  .print-btn {
    margin-top: 20px;
    padding: 10px 15px;
    background: #007BFF;
    color: #fff;
    border: none;
    cursor: pointer;
  }

  .print-btn:hover {
    background: #0056b3;
  }

  .voucher_logo {
    display: block;
    margin: 0 auto 20px auto;
    max-width: 250px;
  }

  @media print {
    body {
      /* font-family: "Times New Roman", serif; */
      background: none;
      color: #000;
    }

    header {
      display: none;
    }

    .voucher {
      border: none;
      width: 100%;
      /* text-align: center; */
    }

    .voucher_header {}

    .print-btn {
      display: none;
      /* Hide button in print */
    }
  }
</style>

<div class="voucher" id="voucher">

  <div class="voucher_header">

    <img src="https://classicjourneys.pk/wp-content/uploads/2026/08/KA-FF-WDT-US-09092024-63450192427-Classic-Journeys-01.png" alt="classic journeys logo" class="voucher_logo">

    <h2>Service Voucher</h2>

  </div>

  <h3>Hotel Accomodation:</h3>

  <? foreach ($bookingData as $booking) : ?>
    <li>
      <p><?= $booking['booking_hotel_name'] ?></p>
      <p><?= $booking['booking_checkin_date'] ?></p>
      <p><?= $booking['booking_checkout_date'] ?></p>
    </li>
  <? endforeach; ?>
  </ul>

</div>

<ul>

<button class="print-btn" onclick="window.print()">Print Voucher</button>