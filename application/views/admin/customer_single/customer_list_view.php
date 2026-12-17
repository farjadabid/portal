<style>
    .customer-list {
    display: grid;
    gap: 16px;
    margin-top: 10px;
}

.customer-card {
    display: block;
    text-decoration: none;
    border: 1px solid #e0e5ec;
    border-radius: 10px;
    background: #f7f9fc;
    padding: 16px;
    transition: background 0.3s ease, transform 0.3s ease;
    color: #333;
}

.customer-card:hover {
    background: #eef3fb;
    transform: scale(1.02);
}

.customer-card .card-body h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.customer-card small {
    display: block;
    margin-top: 8px;
    color: #666;
}


</style>

<div class="container mt-4">
    <h3>Search Results for: <strong><?= htmlspecialchars($search_term) ?></strong></h3>

    <? if (!empty($customers)): ?>
        <div class="customer-list mt-3">
            <? foreach ($customers as $customer): ?>
                <a href="<?= base_url('admin/customer_single/detail/' . $customer['customer_unique_id']) ?>" target="_blank" class="customer-card">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($customer['customer_name']) ?></h5>
                        <small><strong>ID:</strong> <?= htmlspecialchars($customer['customer_unique_id']) ?></small>
                    </div>
                </a>
            <? endforeach; ?>
        </div>
    <? else: ?>
        <p class="text-muted mt-4">No customers found matching "<strong><?= htmlspecialchars($search_term) ?></strong>".</p>
    <? endif; ?>
</div>
