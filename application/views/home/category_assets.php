<section class="brand_assets_page">

    <div class="container">

        <? foreach ($brandData as $brand) : ?>

            <img src="<?= base_url() . $brand['brand_image_path'] . $brand['brand_image'] ?>" alt="logo" class="brand_logo mx-auto">

        <? endforeach ?>

        <? if (!empty($assetData[0]['asset_form_name'])) : ?>

            <ul class="form_links">
                <? foreach ($assetData as $asset) : ?>
                    <li>
                        <a href="<?= $asset['asset_form_link'] ?>" target="_blank">
                            <?= $asset['asset_form_name'] ?>
                        </a>
                    </li>
                <? endforeach ?>
            </ul>

        <? endif ; ?>

        <? if (!empty($assetData[0]['asset_email_body'])) : ?>

            <? foreach ($assetData as $key => $asset) : ?>
                <div class="accordion" id="accordionExample<?= $key ?>">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?= $key ?>" aria-expanded="true" aria-controls="collapseOne">
                                <?= $asset['asset_email_name'] ?>
                            </button>
                        </h2>
                        <div id="collapseOne<?= $key ?>" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample<?= $key ?>">
                            <div class="accordion-body click_to_copy">
                                <strong><?= $asset['asset_email_subject'] ?></strong><br><br>
                                <?= $asset['asset_email_body'] ?>
                            </div>
                        </div>
                    </div>
                </div>
            <? endforeach ?>

        <? endif; ?>

    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var paragraphs = document.querySelectorAll(".click_to_copy");
        paragraphs.forEach(function(paragraph) {
            paragraph.addEventListener("click", function() {
                // Select all text
                var selection = window.getSelection();
                var range = document.createRange();
                range.selectNodeContents(paragraph);
                selection.removeAllRanges();
                selection.addRange(range);

                // Copy selected text to clipboard
                document.execCommand("copy");

                // Show notification for 2 seconds
                var notification = document.createElement("div");
                notification.textContent = "Copied!";
                notification.style.position = "fixed";
                notification.style.top = "10px";
                notification.style.left = "50%";
                notification.style.transform = "translateX(-50%)";
                notification.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
                notification.style.color = "#fff";
                notification.style.padding = "10px 20px";
                notification.style.borderRadius = "5px";
                notification.style.zIndex = "9999";
                document.body.appendChild(notification);
                setTimeout(function() {
                    notification.remove();
                }, 2000);

                // Clear the selection
                selection.removeAllRanges();
            });
        });
    });
</script>