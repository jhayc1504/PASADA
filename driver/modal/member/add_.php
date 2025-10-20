<div class="modal fade" id="AddMember" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
   <div class="modal-content">
      <div class="modal-header">
         <h5 class="modal-title" id="exampleModalLabel">New Membership</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">×</span>
         </button>
      </div>
      <div class="modal-body">
         <div class="row">
            <div class="col-lg-5">
               <h6 class="header p-2">Billing Address</h6>
               <form method="post" action="model/members/add_.php">
               <div class="form-row mb-2">
                  <div class="col">
                     <label for="firstName">First Name</label>
                     <div class="input-group">
                        <input type="text" class="form-control"  name="firstName" placeholder="First Name" aria-label="firstName" aria-describedby="basic-addon1" required>
                     </div>
                  </div>
                  <div class="col">
                     <label for="lastName">Last Name</label>
                     <div class="input-group">
                        <input type="text" class="form-control"  name="lastName" placeholder="last Name" aria-label="lastName" aria-describedby="basic-addon1" required>
                     </div>
                  </div>
               </div>
               <div class="form-group mb-2">
                  <label class="text-dark font-weight-medium">Gender</label>
                  <div class="input-group mb-3">
                     <div class="input-group-prepend">
                           <span class="input-group-text mdi mdi-gender"></span>
                     </div>
                     <select class="form-control" name="gender" required>
                           <option value="" Selected Disabled>Select Gender..</option>
                           <option value="Male">Male</option>
                           <option value="Female">Female</option>
                           <option value="Other">Other</option>
                     </select>
                  </div>
               </div>
               <div class="form-group mb-2">
                  <label class="text-dark font-weight-medium" for="">Birthday</label>
                  <div class="input-group mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text mdi mdi-calendar" ></span>
                     </div>
                     <input type="date" class="form-control" name="birthday" required>
                  </div>
                  <p style="font-size: 90%">ex. Month/Day/Year</p>
               </div>
       

               <div class="form-group mb-2">
                  <label class="text-dark font-weight-medium">Phone</label>
                  <div class="input-group mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text mdi mdi-phone" ></span>
                     </div>
                     <input type="number" class="form-control" name="phone" required>
                  </div>
               </div>
               <div class="form-group mb-2">
                  <label class="text-dark font-weight-medium">Email</label>
                  <div class="input-group mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text mdi mdi-email"></span>
                     </div>
                     <input type="email" class="form-control" name="email" required>
                  </div>
               </div>
               <div class="form-group mb-2">
                  <label for="exampleFormControlTextarea1">Address</label>
                  <textarea class="form-control"  name="address" rows="2" required></textarea>
               </div>
            </div>
            <div class="col-lg-7">
            <h6 class="header p-2">Subscriptions</h6>

            <div class="form-group mb-2">
            <label class="text-dark font-weight-medium">Session</label>
            <div class="input-group mb-3">
               <div class="input-group-prepend">
                  <span class="input-group-text mdi mdi-account-clock-outline"></span>
               </div>
               <?php
                  //$sessionSubscriptionClass = new SessionSubscriptionClass($conn);
                  $sessionSubscription = $MemberClass->Fetch_SessionSubscription();
               ?>
               <select class="form-control" name="session_id" required>
                  <?php while ($session = $sessionSubscription->fetch_assoc()): ?>
                     <?php
                        $sessionId = $session['session_subscription_id'];
                        $subscription = $session['subscription'];
                        $price = $session['price'] ?? 0; // Use ?? to default to 0 if null
                        $durationInMonths = $session['durationInMonths'];
                     ?>
                     <option value="<?php echo $sessionId ?>" data-price="<?php echo $price ?>" data-sessiondaycount="<?php echo $durationInMonths ?>">
                     <?php echo $subscription.'/'.$price ?>
                     </option>
                  <?php endwhile; ?>
               </select>
            </div>
         </div>

         <div class="form-group mb-2">
         <label class="text-dark font-weight-medium">W/Trainer</label>
         <div class="input-group mb-3">
         <div class="input-group-prepend">
                  <span class="input-group-text mdi mdi-account-supervisor"></span>
               </div>
            <?php
               //$TrainerSubscriptionClass = new TrainerSubscriptionClass($conn);
               $trainerSubscription = $MemberClass->Fetch_TrainerSubscription();
            ?>
            <select class="form-control" name="trainer_id" required>
                  <option value="0" selected>No Trainer</option>
               <?php while ($trainer = $trainerSubscription->fetch_assoc()): ?>
                  <?php
                     $subscriptionId = $trainer['trainer_subscription_id'];
                     $subscription = $trainer['subscription'];
                     $price = $trainer['price'] ?? 0; // Use ?? to default to 0 if null
                    // $durationInMonths = $trainer['durationInMonths'];
                     $commission = $trainer['commission'];
                  ?>
                  <option value="<?php echo $subscriptionId ?>" data-price="<?php echo $price ?>" data-commission="<?php echo $commission ?>" data-trainerdaycount="<?php echo $durationInMonths ?>">
                     <?php echo $subscription.'/'.$price ?>
                  </option>
               <?php endwhile; ?>
            </select>
         </div>
      </div>

      <div class="form-group mb-2">
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text mdi mdi-account-supervisor"></span>
        </div>
        <?php
        $SelectScheduleClass = new SelectScheduleClass($conn);
        $selecttrainers = $SelectScheduleClass->Fetch_Trainers();
        ?>
        <select class="form-control" name="selecttrainer_id" id="selecttrainer_id" required>
            <option value="" selected disabled>Select Trainer Name..</option>
            <?php while ($trainer = $selecttrainers->fetch_assoc()): ?>
                <?php
                $selecttrainer_id = $trainer['trainer_id'];
                $trainer_fullname = $trainer['first_name'].' '.$trainer['last_name'];
                ?>
                <option value="<?php echo $selecttrainer_id ?>">
                    <?php echo $trainer_fullname ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
</div>
      <div id="schedule-container">
         <!-- Schedule information will be displayed here -->
      </div>

      <h6 class="header p-2"></h6>
      <div class="form-groups mb-2 bg-success p-1">
    <label class="text-white font-weight-lg">Summary</label>
    
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text">Sessions</span>
        </div>
        <input type="text" class="form-control" id="trainercount_sessioncount" name="session_count" value="" readonly>
    </div>

    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text">Commission</span>
        </div>
        <input type="text" class="form-control p-2" id="commission" value="₱0.00" name="commission" readonly>
    </div>

    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text">Total</span>
        </div>
        <input type="text" class="form-control" id="total" value="₱0.00" name="total" readonly>
    </div>

    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text">Total Income</span>
        </div>
        <input type="text" class="form-control" id="totalIncome" value="₱0.00" name="totalIncome" readonly>
    </div>

       </div>


         </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-pill" data-dismiss="modal">Close</button>
            <button type="submit" name="submit" class="btn btn-success btn-pill">Save</button>
         </div>
      </div>
   </div>
</form>
</div>

<script>
    $(document).ready(function () {
        // Function to update the total when session or trainer is changed
        function updateTotal() {
            var sessionPrice = parseFloat($('select[name=session_id] option:selected').data('price')) || 0;
            var trainerPrice = parseFloat($('select[name=trainer_id] option:selected').data('price')) || 0;

            var sessionCount = parseInt($('select[name=session_id] option:selected').data('sessiondaycount')) || 0;
            var trainerCount = parseInt($('select[name=trainer_id] option:selected').data('trainerdaycount')) || 0;
            var commission = parseInt($('select[name=trainer_id] option:selected').data('commission')) || 0;

            var total = sessionPrice + trainerPrice;
            var totalIncome = total-commission;
            var totalCount = sessionCount;

            // Update the total and session count input fields
            $('#total').val(total.toFixed(2));
            $('#trainercount_sessioncount').val(totalCount);
            $('#commission').val(commission);
            $('#totalIncome').val(totalIncome);
        }

        // Attach the updateTotal function to the change event of session and trainer dropdowns
        $('select[name=session_id], select[name=trainer_id]').change(function () {
            updateTotal();
        });

        // Initialize the total on page load
        updateTotal();
    });
</script>
<!-- Add this script block after including jQuery -->
<script>
    // Get a reference to the select element
    var select = document.getElementById('selecttrainer_id');

    // Add an event listener to detect changes in the select element
    select.addEventListener('change', function () {
        // Get the selected trainer ID
        var selectedTrainerId = this.value;

        // Use AJAX to fetch the schedule information based on the selected trainer ID
        // You'll need to implement the server-side code to handle this AJAX request

        // Example using Fetch API
        fetch('model/members/get_schedule.php?trainer_id=' + selectedTrainerId)
            .then(response => response.json())
            .then(data => {
                // Update the schedule-container with the fetched schedule information
                updateScheduleContainer(data);
            })
            .catch(error => console.error('Error:', error));
    });

    // Function to update the schedule-container with a small table
    function updateScheduleContainer(scheduleData) {
        var scheduleContainer = document.getElementById('schedule-container');
        
        // Clear existing content
        scheduleContainer.innerHTML = '';

        // Create a table with custom styles
        var table = document.createElement('table');
        table.className = 'table table-sm'; // Apply Bootstrap table and table-sm classes
        table.style.width = '100%'; // Set a custom width

        // Create table headers with custom styles
        var thead = document.createElement('thead');
        var headerRow = document.createElement('tr');
          headerRow.style.backgroundColor = 'lightblue'; // Set your desired background color

        var dayHeader = document.createElement('th');
        dayHeader.textContent = 'Day';
        dayHeader.style.width = '30%'; // Set custom width for the Day column
        headerRow.appendChild(dayHeader);

        var timeHeader = document.createElement('th');
        timeHeader.textContent = 'Time';
        timeHeader.style.width = '30%'; // Set custom width for the Time column
        headerRow.appendChild(timeHeader);

        // Add more headers based on your schedule data structure

        thead.appendChild(headerRow);
        table.appendChild(thead);

        // Create table body with custom styles
        var tbody = document.createElement('tbody');

        // Populate table rows with schedule data
        scheduleData.forEach(function (schedule) {
            var row = document.createElement('tr');

            var dayCell = document.createElement('td');
            dayCell.textContent = schedule.day;
            dayCell.style.fontSize = '12px'; // Set custom font size
            row.appendChild(dayCell);

            var timeCell = document.createElement('td');
            timeCell.textContent = schedule.formatted_time;
            timeCell.style.fontSize = '12px'; // Set custom font size
            row.appendChild(timeCell);

            // Add more cells based on your schedule data structure

            tbody.appendChild(row);
        });

        table.appendChild(tbody);
        scheduleContainer.appendChild(table);
    }
</script>


<script>
  $(document).ready(function () {
    // Initial check on page load
    checkTrainerSelection();

    // Bind the change event on the first select element
    $('select[name="trainer_id"]').change(function () {
      // Call the function when the selection changes
      checkTrainerSelection();
    });

    function checkTrainerSelection() {
      // Get the selected value in the first select element
      var selectedValue = $('select[name="trainer_id"]').val();

      // If "No Trainer" is selected, hide the second select; otherwise, show it
      if (selectedValue === "0") {
        $('#selecttrainer_id').prop('disabled', true).val('');
      } else {
        $('#selecttrainer_id').prop('disabled', false);
      }
    }
  });
</script>



