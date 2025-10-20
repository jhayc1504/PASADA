<div class="modal fade" id="view-<?php echo $member_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">View Profile</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-5">
            <form method="post" action="model/members/edit_.php">
                <input type="hidden" name="member_id" value="<?php echo $member_id ?> ">
              <!-- First Name and Last Name -->
              <div class="form-row mb-2">
               <h6 class="header p-2">Personal Details</h6>
                <div class="col">
                  <label for="firstName">First Name</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First Name" aria-label="firstName" aria-describedby="basic-addon1" readonly value="<?php echo $first_name; ?>">
                  </div>
                </div>
                <div class="col">
                  <label for="lastName">Last Name</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last Name" aria-label="lastName" aria-describedby="basic-addon1" readonly value="<?php echo $last_name; ?>">
                  </div>
                </div>
              </div>

              <!-- Birthday -->
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium" for="">Birthday</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-calendar" id="birthday"></span>
                  </div>
                  <input type="date" class="form-control" name="birthday" required value="<?php echo $date_of_birth; ?>" readonly>
                </div>
                <p style="font-size: 90%">ex. Month/Day/Year</p>
              </div>

              <!-- Gender -->
              <div class="gender mb-2">
                <label class="d-block" for="Gender">Gender <i class="mdi mdi-help-circle-outline"></i></label>
                <div class="custom-control custom-radio d-inline-block mr-3 mb-3">
                  <input type="radio" id="customRadio4" name="gender" class="custom-control-input" value="Male" required <?php echo ($gender === "Male") ? 'checked' : ''; ?>>
                  <label class="custom-control-label" for="customRadio4">Male</label>
                </div>
                <div class="custom-control custom-radio d-inline-block mr-3 mb-3">
                  <input type="radio" id="customRadio5" name="gender" value="Female" class="custom-control-input" <?php echo ($gender === "Female") ? 'checked' : ''; ?>>
                  <label class="custom-control-label" for="customRadio5">Female</label>
                </div>
                <div class="custom-control custom-radio d-inline-block mr-3 mb-3">
                  <input type="radio" id="customRadio6" name="gender" value="Other" class="custom-control-input" <?php echo ($gender === "Other") ? 'checked' : ''; ?>>
                  <label class="custom-control-label" for="customRadio6">Other</label>
                </div>
              </div>

              <!-- Phone -->
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Phone</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-phone" id="phone"></span>
                  </div>
                  <input type="number" class="form-control" name="phone" readonly value="<?php echo $phone; ?>">
                </div>
              </div>

              <!-- Email -->
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Email</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-email"></span>
                  </div>
                  <input type="email" class="form-control" name="email" readonly value="<?php echo $email; ?>">
                </div>
              </div>
              <!-- Address -->
              <div class="form-group mb-2">
                <label for="exampleFormControlTextarea1">Address</label>
                <textarea class="form-control" id="address" name="address" rows="2" readonly><?php echo $address; ?></textarea>
              </div>  
              </div>

              <div class="col-lg-7">
             <h6 class="header p-2">Subscriptions</h6>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Session</label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" name="email"  value="<?php echo $session_subscription_id ?>" readonly>
                </div>
              </div>

            <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">W/Trainer</label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" name="email"  value="<?php echo $trainer_subscription_id ?>" readonly>
                </div>
              </div>

            
            <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Trainer Name</label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" name="email"  value="<?php echo $trainer_name; ?>" readonly>
                </div>
              </div>

           
              <div class="form-group mb-2">
                <label for="exampleFormControlTextarea1">Trainer Schedule</label>
                <textarea class="form-control" id="address" name="address" rows="2" readonly><?php echo $trainer_schedule; ?></textarea>
              </div>  
            <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Total Payment</label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" name="email" required value="<?php echo $totalPayment; ?>" readonly>
                </div>
              </div>
            </div>


            </div>
            <div class="modal-footer">
        </div>
          </form>
      </div>

    </div>
  </div>
</div>
