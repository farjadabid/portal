<? foreach ($customerData as $key => $asset) : ?>

    <a href="<?= base_url() . 'customer_detail/' . $asset['customer_slug']?>">
        <p><?= $asset['customer_name']?></p>
    </a>

<? endforeach ; ?>