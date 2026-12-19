<div class="misc_page">
<div class="container">
<div class="row">



<? foreach ($miscData as $misc) : ?>


            <div class="misc_text_title">
                <h2>
                    <?= $misc['miscellaneous_name'] ?>
                </h2>
            </div>
            <div class="misc_text_body">
                <?= $misc['miscellaneous_text_body'] ?>
            </div>


<? endforeach ?>

</div>
</div>
</div>