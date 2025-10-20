<div class="modal fade" id="qrCodeModal-<?php echo $member_id ?>" tabindex="-1" role="dialog" aria-labelledby="qrCodeModalLabel-<?php echo $payment_id ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="displaytext">Click to Download</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Professional card with background image -->
                <div class="professional-card" id="frame-<?php echo $member_id ?>">
                    <div class="card-bg">
                    </div>
                    <div class="card-content bg-white">
                      <img src="../qrcode/<?php echo $qrcode ?>.png" alt="QR Code for <?php echo $name ?>" class=" ">
                        <h3 class="text-center"><?php echo $qrcode ?></h3>
                        <span class="text-center"><?php echo $user_type ?></span>
                        <h2 class="card-title"><?php echo $name ?></h2>
                    </div>
                </div>
                <!-- End professional card -->
            </div>
            <div class="modal-footer">
                <button id='download-<?php echo $member_id ?>' class='download table btn btn-primary '  onclick='downloadtable(<?php echo $member_id ?>)'>Click Download</button>
            </div>
        </div>
    </div>
</div>
