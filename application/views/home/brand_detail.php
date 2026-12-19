<section class="list-sec p-70">
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                
                <div class="category_row wow fadeInDown" data-wow-duration="2s">

                    <? foreach ($categoryItem as $category) : ?>

                        <div class="col-lg-3 col-md-4 col-6">

                            <div class="brd-box">

                                <a href="<?= base_url() . 'category_assets/?type=' . $category['category_slug'] . '&brand=' . $brandDetail['brand_slug']?>" class="brand-logo">

                                    <img src="<?= base_url() . $category['category_image_path'] . $category['category_image'] ?>" alt="logo">

                                    <h5><?= $category['category_name'] ?></h5>

                                </a>

                            </div>

                        </div>

                    <? endforeach ?>

                    <!-- <img src="<?= base_url() . $brandDetail['brand_image_path'] . $brandDetail['brand_image'] ?>" alt="">

                    <? if (!empty($brandDetail['brand_form_url'])) : ?>
                        <ul class="asd">
                            <?php
                            $urls = explode(",", $brandDetail['brand_form_url']);
                            $names = explode(",", $brandDetail['brand_form_name']);
                            foreach ($urls as $key => $val) : ?>
                                <li>
                                    <a href="<?= $val ?>" target="_blank">
                                        <?= isset($names[$key]) ? $names[$key] : ''; ?>
                                    </a>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    <? endif ?> -->
                </div>
            </div>
        </div>
    </div>
</section>

