<? global $config; ?>
<style>
    .dash {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        text-align: center;
    }
</style>
<!-- Dashboard Title start -->
<!-- <div class="row">
    <div class="col-md-12">
        <div class="inner-page-header dash">
            <h1>Dashboard <small>overview &amp; stats </small></h1>
            <h1>..:: Welcome To Admin Area ::..</h1>
        </div>
    </div>
</div> -->

<!-- <form action="</?= base_url('admin/customer_single/search_customers'); ?>" method="post">
        <input type="text" name="search" placeholder="Search customers..." required>
        <button type="submit">Search</button>
    </form> -->


<div class="row">
    <div class="dashboard_search_bar">
        <input type="text" id="searchInput" name="search" placeholder="🔍 Search customers..." autocomplete="off">
        <div class="loading-spinner" id="loadingSpinner" style="display:none;"></div>
        <!-- <span class="search-icon">🔍</span> -->
        <div id="searchResults"></div>
    </div>
</div>

<? if ($bookingData) : ?>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Hotel Name</th>
                    <th scope="col">Check-in Date</th>
                    <th scope="col">Check-out Date</th>
                    <th scope="col">Edit</th>
                </tr>
            </thead>
            <tbody>
                <? foreach ($bookingData as $key => $val) : ?>
                    <tr>
                        <td><?= $val['customer_name'] ?></td>
                        <td><?= $val['booking_hotel_name'] ?></td>                        
                        <td><?= $val['booking_checkin_date'] ?></td>
                        <td><?= $val['booking_checkout_date'] ?></td>
                        <td><a href="<?= base_url('admin/booking/add/' . $val['booking_id']) ?>" class="btn btn-sm btn-primary" target="_blank">Edit</a></td>
                    </tr>
                <? endforeach ?>
            </tbody>
        </table>
    </div>
<? endif ; ?>

<!-- </? 
echo "<pre>";
print_r($this->session->userdata());
echo "</pre>";

?> -->

<?php

// Set year

$year = date('Y');

// Set all months data

if (array_filled($order_history)) {

    $months_data = array_column($order_history, 'month');

    // Remove 0 key name.

    array_unshift($months_data, "");

    unset($months_data[0]);



    $jan = (array_search('1', $months_data)) ? $order_history[array_search('1', $months_data) - 1]['count'] : 0;

    $feb = (array_search('2', $months_data)) ? $order_history[array_search('2', $months_data) - 1]['count'] : 0;

    $mar = (array_search('3', $months_data)) ? $order_history[array_search('3', $months_data) - 1]['count'] : 0;

    $apr = (array_search('4', $months_data)) ? $order_history[array_search('4', $months_data) - 1]['count'] : 0;

    $may = (array_search('5', $months_data)) ? $order_history[array_search('5', $months_data) - 1]['count'] : 0;

    $jun = (array_search('6', $months_data)) ? $order_history[array_search('6', $months_data) - 1]['count'] : 0;

    $jul = (array_search('7', $months_data)) ? $order_history[array_search('7', $months_data) - 1]['count'] : 0;

    $aug = (array_search('8', $months_data)) ? $order_history[array_search('8', $months_data) - 1]['count'] : 0;

    $sep = (array_search('9', $months_data)) ? $order_history[array_search('9', $months_data) - 1]['count'] : 0;

    $oct = (array_search('10', $months_data)) ? $order_history[array_search('10', $months_data) - 1]['count'] : 0;

    $nov = (array_search('11', $months_data)) ? $order_history[array_search('11', $months_data) - 1]['count'] : 0;

    $dec = (array_search('12', $months_data)) ? $order_history[array_search('12', $months_data) - 1]['count'] : 0;
} else {

    $jan = 0;

    $feb = 0;

    $mar = 0;

    $apr = 0;

    $may = 0;

    $jun = 0;

    $jul = 0;

    $aug = 0;

    $sep = 0;

    $oct = 0;

    $nov = 0;

    $dec = 0;
}

?>



<script>
    $(function() {



        // CanvasJS column chart to show revenue from Jan 2015 - Dec 2015

        var revenueColumnChart = new CanvasJS.Chart("revenue-column-chart", {

            animationEnabled: true,

            backgroundColor: "transparent",

            theme: "theme2",

            axisX: {

                labelFontSize: 14,

                valueFormatString: "MMM YYYY"

            },

            axisY: {

                labelFontSize: 14,

                prefix: ""

            },

            toolTip: {

                borderThickness: 0,

                cornerRadius: 0

            },

            data: [

                {

                    type: "column",

                    yValueFormatString: "###,###.##",

                    dataPoints: [

                        {
                            x: new Date('Jan <?php echo $year; ?>'),
                            y: <?php echo $jan; ?>
                        },

                        {
                            x: new Date('Feb <?php echo $year; ?>'),
                            y: <?php echo $feb; ?>
                        },

                        {
                            x: new Date('Mar <?php echo $year; ?>'),
                            y: <?php echo $mar; ?>
                        },

                        {
                            x: new Date('Apr <?php echo $year; ?>'),
                            y: <?php echo $apr; ?>
                        },

                        {
                            x: new Date('May <?php echo $year; ?>'),
                            y: <?php echo $may; ?>
                        },

                        {
                            x: new Date('Jun <?php echo $year; ?>'),
                            y: <?php echo $jun; ?>
                        },

                        {
                            x: new Date('Jul <?php echo $year; ?>'),
                            y: <?php echo $jul; ?>
                        },

                        {
                            x: new Date('Aug <?php echo $year; ?>'),
                            y: <?php echo $aug; ?>
                        },

                        {
                            x: new Date('Sep <?php echo $year; ?>'),
                            y: <?php echo $sep; ?>
                        },

                        {
                            x: new Date('Oct <?php echo $year; ?>'),
                            y: <?php echo $oct; ?>
                        },

                        {
                            x: new Date('Nov <?php echo $year; ?>'),
                            y: <?php echo $nov; ?>
                        },

                        {
                            x: new Date('Dec <?php echo $year; ?>'),
                            y: <?php echo $dec; ?>
                        }

                    ]

                }

            ]

        });



        revenueColumnChart.render();



    });



    // Box counter animate

    $('.counterup').each(function() {

        var $this = $(this);

        jQuery({
            Counter: 0
        }).animate({
            Counter: $this.text()
        }, {

            duration: 1000,

            easing: 'swing',

            step: function() {

                $this.text(Math.ceil(this.Counter));

            }

        });

    });



    // Set calendar events

    var calendar_event = <?php echo json_encode($events); ?>;



    // Set User Widget variable

    var activeUsers = '<?php echo $agent['user_counts']; ?>';

    var desktopUsers = '<?php echo $agent['desk_users']; ?>';

    var mobileUsers = '<?php echo $agent['mob_users']; ?>';

    // Use real-time.js
</script>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let query = this.value.trim();
        let resultContainer = document.getElementById('searchResults');
        let spinner = document.getElementById('loadingSpinner');

        if (query.length < 2) {
            let items = resultContainer.querySelectorAll('.result-card');
            items.forEach(item => item.classList.remove('show'));
            setTimeout(() => {
                resultContainer.innerHTML = '';
            }, 300);
            spinner.style.display = 'none';
            return;
        }

        spinner.style.display = 'block';

        fetch("<?= base_url('admin/customer_single/search_customers'); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'search=' + encodeURIComponent(query)
            })
            .then(response => response.json())
            .then(data => {
                resultContainer.innerHTML = '';
                spinner.style.display = 'none';

                data.forEach((customer, index) => {
                    let card = document.createElement('a'); // now using <a> as the wrapper
                    // card.href = "</?= base_url() ?>admin/customer_single/detail/" + customer.customer_unique_id;
                    card.href = "<?= base_url() ?>admin/customer/add/" + customer.customer_id;
                    card.target = "_blank";
                    card.className = 'result-card fade-item';

                    card.innerHTML = `
  <div class="card-content">
    <p>${customer.customer_name}</p>
  </div>
`;

                    resultContainer.appendChild(card);

                    setTimeout(() => {
                        card.classList.add('show');
                    }, 100 * index); // staggered fade-in

                });
            });
    });
</script>