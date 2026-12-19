<h2>Search Results</h2>

<? if (!empty($customerData)) : ?>
    <ul>
        <? foreach ($customerData as $customer): ?>
            <li>
                <a href="<?= base_url() . 'admin/customer_single/detail/' . $customer['customer_unique_id'] ?>" target="_blank">
                    <p><?= $customer['customer_name'] ?></p>
                </a>
            </li>
        <? endforeach; ?>
    </ul>
<? else: ?>
    <p>No customers found for: <strong><?= $searchKeyword; ?></strong></p>
<? endif; ?>