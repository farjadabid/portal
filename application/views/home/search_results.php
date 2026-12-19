<div class="container">
    <div class="row">
        <h2>Search Results</h2>
        <? if (!empty($customerData)) : ?>
            <ul>
                <? foreach ($customerData as $customer): ?>
                    <li>
                        <a href="<?= base_url() . 'customer_detail/' . $customer['customer_unique_id'] ?>">
                            <p><?= $customer['customer_name'] ?></p>
                        </a>
                    </li>
                <? endforeach; ?>
            </ul>
        <? else: ?>
            <p>No customers found for: <strong><?= $searchKeyword; ?></strong></p>
            <a href="<?= base_url() ?>" style="color: blue;">Home</a>
        <? endif; ?>
    </div>
</div>