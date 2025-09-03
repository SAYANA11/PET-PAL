
<body>
  <div class="container-fluid">
    <div class="row">
      <?php include('admin_sidebar.php'); ?>

      <div class="col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
          <div class="col">
            <div class="search-container">
              <i class="fas fa-search search-icon"></i>
              <input type="text" placeholder="Search..." class="search-bar">
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="Girl Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>
        <div id="myPetSection" class="section">
          <h2>Balance of Boarding</h2>

          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone Number</th> <!-- New column for phone number -->
                <th>Balance</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($users)) {
                  foreach ($users as $index => $user) { 
                    $isBanned = $user['verify_status'] == 0;
                    ?>
                      <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone_number']); ?></td> <!-- Display phone number -->
                        <td><?php echo $user['balance'] !== null ? htmlspecialchars($user['balance']) : 'None'; ?></td>
                        <td>
                          <!-- Display Ban/Unban Button -->
                          <button class="ban-btn <?php echo $isBanned ? 'btn-danger' : 'btn-success'; ?>" onclick="toggleBan(<?php echo $user['user_id']; ?>)">
                            <?php echo $isBanned ? 'Unban' : 'Ban'; ?>
                          </button>
                        </td>
                      </tr>
                  <?php }
              } else { ?>
                  <tr>
                      <td colspan="6">No data found</td>
                  </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle Ban/Unban status using AJAX
    function toggleBan(userId) {
      // Perform AJAX request to update the user's verify_status
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'ban_unban_action.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
          // Reload the page after action
          location.reload();
        }
      };
      // Send user ID to toggle the ban status
      xhr.send('user_id=' + userId);
    }
  </script>
</body>
</html>