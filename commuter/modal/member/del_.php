<div class="modal fade" id="del-<?php echo $member_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalGrid" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalGridTitle">Delete Member</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="model/members/del_.php" method="post">
            <input hidden name="member_id" value="<?php echo $member_id ?>">
          <div class="container-fluid">
            <div class="row">
              <div class="form-group col-md-12 mb-4">
               Are you sure you want to delete  this member name " <?php echo $name ?> "?
              </div>
            </div>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-pill" data-dismiss="modal">Close</button>
        <button type="submit" name="submit" class="btn btn-success btn-pill">Yes</button>
      </div>
      </form>
    </div>
  </div>
</div>
