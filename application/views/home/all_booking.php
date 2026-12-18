<div class="container">
    <div class="row">
        <div class="main_section customer_list">
            <form action="<?= base_url('home/search_customers'); ?>" method="post">
                <input type="text" name="search" placeholder="Search customers..." required>
                <button type="submit">Search<i class="fa-solid fa-magnifying-glass" style="color: #fff;"></i></button>
            </form>
            <ul>
                <? foreach ($customerData as $customer) : ?>
                    <li>
                        <!-- <a href="</?= base_url() . 'customer_detail/' . $customer['customer_slug'] ?>"> -->
                        <a href="<?= base_url() . 'customer_detail/' . $customer['customer_unique_id'] ?>">
                            <p><?= $customer['customer_name'] ?></p>
                        </a>
                    </li>
                <? endforeach; ?>
            </ul>
        </div>
    </div>
</div>