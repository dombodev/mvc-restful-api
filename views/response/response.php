<?php 
// var_dump($env); 
// var_dump($data);
// exit; ?>
<!-- aaaaaaaaaaa -->
<div class="container">
<div class="card">
    <div class="face face1">
      <div class="content">
        <span class="stars"></span>
        <h2 class="java">Select Different Parameters</h2>
        <p class="java">Back to the Form</p>
      </div>
    </div>
    <div class="face face2">
      <h2><a href="http://training.local/api2/public/index.php"> Go Back </a></h2>
    </div>
  </div>


  <div class="card">
    <div class="face face1">
      <div class="content">
        <span class="stars"></span>
        <!-- <h2 class="java">Request Status Code: <?php echo $data['status_code']; ?></h2> -->
        <p class="java">Request Status Code: <?php echo $data['status_code']; ?></p>
        <p class="java">Resource: <?php echo ucfirst($data['resource']); ?></p>
        <p class="java">Request type: <?php echo $data['request']; ?></p>
        <p class="java">Created/Updated ID: <?php echo isset($data['created']) ? $data['created'] : $data['updated'] ?></p>
        <p class="java">Error: <?php echo $data['error']; ?></p>
      </div>
    </div>
    <div class="face face2">
      <h2>Request</h2>
    </div>
  </div>

  <div class="card">
    <div class="face face1">
      <div class="content">
        <span class="stars"></span>
        <h2 class="python">{????}</h2>
        <?php //var_dump($data); exit;
            foreach ($data['records'] as $index => $record) {
              foreach ($record as $key => $value) {
                echo '
                  <p class="python"><strong>'. $key . '</strong> : ' . $value .'</p>                
                  ';
                }
                echo '<hr class="border border-danger border-3 opacity-50"/>';
              } ?>
        <!-- <p class="python"><?php //echo $data[0]['first_name']; ?></p> -->
      </div>
    </div>
    <div class="face face2">
      <h2>Response</h2>
    </div>
  </div>
</div>