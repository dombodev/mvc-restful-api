<?php //var_dump($env); //var_dump($data); exit; ?>

<body class="large-screen">
  <div class="wrap">
    <!-- TODO: apply to main conten block and inherit elsewhere   Home Button -->
  <a class="btn btn-primary" href="http://training.local/api2/public/index.php" role="button" target="_self">Home</a>
    <div class="btn-toolbar buttons">
      <div class="btn-group">
        <button id="desktop" class="btn btn-primary">
        <i class="fa fa-desktop" aria-hidden="true"></i>
        Desktop Table
      </button>
      </div>
      <div class="btn-group">
        <button id="mobile" class="btn btn-default">
        <i class="fa fa-mobile-phone" aria-hidden="true"></i>
        Mobile Card List
      </button>
      </div>
    </div>
    <div class="table-wrapper">
      <table class="table-responsive card-list-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
            <?php //var_dump($data); exit;
            foreach ($data as $index => $record) {
                echo '
                <tr>
                    <td data-title="Column #1">'. $record["id"] . '</td>
                    <td data-title="Column #2">'. $record["first_name"] .'</td>
                    <td data-title="Column #3">'. $record["last_name"] .'</td>
                    <td data-title="Column #4">'. $record["email"] .'</td>
                    <td data-title="Column #5">'. $record["gender"] .'</td>
                    <td data-title="Column #5">'. $record["ip_address"] .'</td>
                </tr>         
                ';
                } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>