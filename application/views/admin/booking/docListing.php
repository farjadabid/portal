<? if ($userDocs) : ?>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Document Name</th>
                    <th scope="col">View</th>
                </tr>
            </thead>
            <tbody>
                <? foreach ($userDocs as $key => $val) : ?>
                    <tr>
                        <td><?= $val['upload_id'] ?></td>
                        <td><?= $val['upload_name'] ?></td>
                        
                        <td><a href="<?= base_url() . $val['upload_image_path'] . $val['upload_file'] ?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i>&nbsp;View</a></td>

                    </tr>
                <? endforeach ?>
            </tbody>
        </table>
    </div>
<? else : ?>
    <div class="text-center not-found">
        <div class="alert alert-danger" role="alert">
            <h4>No Documents Found</h4 class="m-0 p-0">
        </div>
    </div>
<? endif ?>