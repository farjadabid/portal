<style type="text/css">
    #image_table {
        border: 0px solid blue;
        padding: 10px;
    }
</style>
</head>

<body>
    <br />
    <div class="container">
        <div id="docsListing">

        </div>
    </div>
</body>

</html>


<script>
    $(document).ready(function() {
        userDocsListing();       

        function userDocsListing() {
            var pathArray = window.location.pathname.split('/');
            var id = pathArray[5];
            $.ajax({
                url: '<?= base_url() ?>admin/booking/fetchUserDocs',
                type: 'POST',
                data: {
                    id: id
                },
                dataType: "html",
                success: function(data) {
                    $('#docsListing').html(data);
                }
            });
        }
    });
</script>