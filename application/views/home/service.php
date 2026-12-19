<div class="container">
    <div class="row">
        <form class="wow fadeInDown" data-wow-duration="2s" method="POST" id="service" action="javascript:;">
            <div class="row">

                <div class="col-lg-6 col-md-6 col-12">
                    <input type="text" id="service_name" name="service_name" placeholder="Service Name">
                </div>

                <div class="col-lg-6 col-md-6 col-12">

                    <select id="service_booking_id" name="service_booking_id">
                        <option value="">Select Booking</option>
                        <? foreach ($bookingData as $booking) : ?>
                            <option value="<?= $booking['booking_id']; ?>"><?= htmlspecialchars($booking['booking_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <? endforeach; ?>
                    </select>

                </div>

                <div class="col-lg-6 col-md-6 col-12 ">
                    <input type="date" id="service_start_date" name="service_start_date">
                </div>

                <div class="col-lg-6 col-md-6 col-12 ">
                    <input type="date" id="service_end_date" name="service_end_date">
                </div>

                <div class="col-12">
                    <textarea id="service_notes" name="service_notes" placeholder="Notes"></textarea>
                </div>

                <div class="col-12">
                    <button class="btn-theme">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#service_booking_id").select2();

        $("#service").submit(function(event) {
            event.preventDefault();
            var service_name = $("#service_name").val();
            var service_booking_id = $("#service_booking_id").val();
            var service_start_date = $("#service_start_date").val();
            var service_end_date = $("#service_end_date").val();
            var service_notes = $("#service_notes").val();
            if (service_name == '') {
                AdminToastr.error("Name Required");
                return;
            }
            if (service_booking_id == '') {
                AdminToastr.error("Booking Required");
                return;
            }

            var formData = $('#service').serialize();
            $.ajax({
                method: 'POST',
                url: '<?= base_url() ?>serviceEntry',
                data: formData,
                dataType: "json",
                success: function(response) {
                    if (response.status == 0) {
                        AdminToastr.error(response.txt, 'Error');
                        return
                    } else {
                        AdminToastr.success(response.txt, 'Success');
                        $('#service')[0].reset()
                    }
                },
                error: function() {
                    AdminToastr.error("Unable to submit the service. Please try again.", 'Error');
                }
            });
        });
    });
</script>