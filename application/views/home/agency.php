

<div class="container">

    <div class="row">

        <input type="text" class="search_bar" id="searchInput" placeholder="Search Agency Name" onkeyup="filterAgencys()">

    </div>

    <div class="row">

        <div class="col-12">

            <ul class="agency_list">

                <? foreach ($agencyData as $key => $asset) : ?>

                    <!-- <div class="col-lg-4 col-md-6 col-12 agency_col"> -->

                    <!-- <div class="single_agency"> -->

                    <li class="agency_col">

                        <a href="<?= base_url() . 'agency_client/' . $asset['agency_slug'] ?>">

                            <!-- <img src="</?= base_url() . ($asset['agency_logo'] ? $asset['agency_image_path'] . $asset['agency_logo'] : 'assets/uploads/logo/no-image.jpg') ?>" class="agency_logo_img"> -->

                            <p class="agency_name"><?= $asset['agency_name'] ?></p>

                        </a>

                    </li>

                    <!-- </div> -->

                    <!-- </div> -->

                <? endforeach; ?>

            </ul>

        </div>

    </div>

</div>


<script>
    function filterAgencys() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const agencies = document.querySelectorAll('.agency_col');

        agencies.forEach(agency => {
            const agencyName = agency.querySelector('.agency_name').textContent.toLowerCase();
            // const flightDetails = accordion.querySelector('.accordion-body').textContent.toLowerCase();
            // const packageDetails = accordion.querySelector('.accordion-body').textContent.toLowerCase();

            if (agencyName.includes(searchValue)) {
                agency.style.display = ''; // show the accordion
            } else {
                agency.style.display = 'none'; // hide the accordion
            }
        });
    }
</script>