<style>
  .al {
    text-align: right;
    line-height: 5px;
    border-top: 1px dotted;
  }

  .cc {
    width: 75%;
    margin-right: auto;
    margin-left: auto;
  }

  .main-head-c {
    margin-bottom: 80px;
  }

  .cn-al {
    line-height: 30px;
    text-transform: none;
    text-align: center;
    font-size: 16px;

  }

  .cchead {
    font-weight: 1000;
    text-align: center;
    margin-top: 30px;
    margin-bottom: -20px;
    color: #409998;
  }

  td {
    text-align: center !important;
  }

  th {
    text-align: center !important;
  }
</style>
<div class="col-12">
    <div class="card mb-4">
        <div class="card-header"><strong>Payment Successfull</strong></div>
        <div class="card-body">
            <div class="container">
                <div class="row">
                    <h2 class="cchead">Your Spot For Adds Is Avaiable.</h2>
                    <div class="cn-al">
                      <br>
                      <p>Payment ID: <span style="font-weight:700;"><?= $order_number ?></span></p>
                
                      <p>Order Amount: <span style="font-weight:700;">$<?= number_format(($order_total), 2) ?></span></p>
                     
                
                      For any query or concerns, please feel free to contact us at:
                      <p style="font-style: italic;line-height: 24px;color: rgb(63 147 146);margin-bottom: 5px;"><b>Email:</b> <?= g('db.admin.email') ?></p>
                      <p style="font-style: italic; line-height: 10px; color:rgb(63 147 146);"><b>Phone:</b> <?= g('db.admin.phone') ?></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>