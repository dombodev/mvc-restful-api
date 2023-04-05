<?php //var_dump($data); exit; ?>

<body class="large-screen">
  <div class="wrap">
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
            <th>Name</th>
            <th>Country</th>
            <th>Info</th>
            <th>Year</th>
          </tr>
        </thead>
        <tbody>
            <?php //var_dump($data); exit;
            foreach ($data as $index => $record) {
                echo '
                <tr>
                    <td data-title="Column #1">'. $record["id"] . '</td>
                    <td data-title="Column #2">'. $record["name"] .'</td>
                    <td data-title="Column #3">'. $record["country"] .'</td>
                    <td data-title="Column #4">'. $record["info"] .'</td>
                    <td data-title="Column #5">'. $record["year"] .'</td>
                </tr>         
                ';
                } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>