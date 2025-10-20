<!-- 
<!-- View My profile-->
<div class="modal fade" id="modal-myprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header justify-content-end border-bottom-0">
      <button type="button" class="btn-close-icon" data-dismiss="modal" aria-label="Close">
          <i class="mdi mdi-close"></i>
        </button>
      </div>
      <div class="modal-body pt-0">
        <div class="row no-gutters">
          <div class="col-md-6">
            <div class="profile-content-left px-4">
              <div class="card text-center px-0 border-0">
                <div class="card-img mx-auto"> 
                  <img class="rounded-circle" src="<?php echo ($ProfileById['photo'] == '') ? '../assets/user/profile/LOGO1.png' : '../uploads/'.$ProfileById['photo']; ?>" alt="user image" width="30%">
                </div>
                <div class="card-body">
                  <h4 class="py-2"> <?php echo $firstName . ' ' . $lastName; ?> </h4>
                  <p> <?php echo $email; ?> </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="contact-info px-4">
              <h4 class="mb-1">Account Details</h4>
              <p class="text-dark font-weight-medium pt-4 mb-2">Username</p>
              <p> <?php echo $username; ?> </p>
              <p class="text-dark font-weight-medium pt-4 mb-2">Email address</p>
              <p> <?php echo $email; ?> </p>
              <p class="text-dark font-weight-medium pt-4 mb-2">Phone Number</p>
              <p> <?php echo $phone_number; ?> </p>
            </div>
          <br>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Edit My profile-->
<div class="modal fade" id="modal-editmyprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header justify-content-end border-bottom-0">
        <button type="button" class="btn-close-icon" data-dismiss="modal" aria-label="Close">
          <i class="mdi mdi-close"></i>
        </button>
      </div>
      
      <div class="modal-body pt-0">
        <form action="model/profile/edit_.php" method="post"  enctype="multipart/form-data">
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" />
        <div class="row no-gutters">
          <div class="col-md-6">
            <div class="profile-content-left px-4">
            <div class="card text-center px-0 border-0">
              <div class="card-img mx-auto">
                <img class="rounded-circle" src="<?php echo ($ProfileById['photo'] == '') ? '../assets/images/profile-default.png' : '../uploads/'.$ProfileById['photo']; ?>" alt="user image" id="review" width="30%">
              </div>
              <div class="card-body">
                <h4 class="py-2"><?php echo $firstName . ' ' . $lastName; ?></h4>
                <p><?php echo $email; ?></p>
                <input type="file" accept="image/*" id="uploadInput" name="photo"  style="display: none;">
                <label for="uploadInput" class="btn btn-light btn-pill btn-md my-4">Change Photo</label>
              </div>
            </div>

            <script>
              const uploadInput = document.getElementById('uploadInput');
              const reviewImage = document.getElementById('review');

              uploadInput.addEventListener('change', (event) => {
                const selectedImage = event.target.files[0];
                if (selectedImage) {
                  const imageUrl = URL.createObjectURL(selectedImage);
                  reviewImage.src = imageUrl;
                }
              });
            </script>

            </div>
          </div>
          <div class="col-md-6">
            <div class="contact-info px-4">
              <h4 class="mb-1">Account Settings</h4>
              <div class="form-row mb-2">
                <div class="col">
                  <label for="firstName">First Name</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="" name="firstName" value="<?php echo $firstName; ?>" placeholder="First Name" aria-label="firstName" aria-describedby="basic-addon1" required>
                  </div>
                </div>
                <div class="col">
                  <label for="lastName">Last Name</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="" name="lastName" value="<?php echo $lastName; ?>" placeholder="last Name" aria-label="lastName" aria-describedby="basic-addon1" required>
                  </div>
                </div>
              </div>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Username</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-account-settings"></span>
                  </div>
                  <input type="text" class="form-control" name="username" value="<?php echo $username; ?>" required>
                </div>
              </div>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Email Address</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-email" ></span>
                  </div>
                  <input type="email" class="form-control" name="email"  value="<?php echo $email; ?>"  required>
                </div>
              </div>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Phone</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-phone" ></span>
                  </div>
                  <input type="number" class="form-control" name="phone"  value="<?php echo $phone_number; ?>" required>
                </div>
              </div>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">New Password</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-pencil-lock" ></span>
                  </div>
                  <input type="password" class="form-control" name="newpass" required>
                </div>
              </div>
              <div class="form-group mb-2">
                <label class="text-dark font-weight-medium">Confirm Password</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text mdi mdi-pencil-lock" ></span>
                  </div>
                  <input type="password" class="form-control" name="confirmpass" required>
                </div>
              </div>
              <button type="submit" class="btn btn-primary btn-md " name="submit">Save</button>
            </div>
          </div>
        </div>
      </form>
      </div>
    </div>
  </div>
</div> -->