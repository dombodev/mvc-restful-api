<div>
  <div class="login">
    <p>User: <?php echo isset($_SESSION['user']) ? $_SESSION['user']['email'] : ''; ?></p>
    <p>Registered:
        <?php echo isset($_SESSION['user']['registered']) ? $_SESSION['user']['registered'] : '0000-00-00'; ?>
    </p>
    <?php echo !isset($_SESSION['user']) ?
        '<a href="../public/register.php" type="button" class="btn btn-success">Login</a>' :
        '<a href="../public/login.php" type="button" class="btn btn-success">Profile</a>
        <a href="../public/logout.php" type="button" class="btn btn-danger">Logout</a>
       ';
    ?>
    <!-- <select>Choose API Authentication type</select> -->
  </div>
        <div class="row align-items-center" style="height: 100vh;">
          <div class="mx-auto col-10 col-md-8 col-lg-6">
           <!-- Form -->
            <form class="rest_form" id="rest_form" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="POST">
            <h1 class="text-center mb-3">Make request to the API</h1>
            <!-- Input fields -->
            <div class="form-group">
              <div class="form-group">
                <label for="rest_form_resource"
                    class="rest_form_resource"
                    style="font-weight:bold"
                >Resource Data type:
                </label>
                <select class="form-select my-2"
                    aria-label="Resource type"
                    id="rest_form_resource"
                    name="rest_form_resource"
                >
                  <option value="">Choose an option</option>
                  <option value="users">Users</option>
                  <option value="movies">Movies</option>
                </select>
              </div>
              <hr class="rounded" style="border-top: 12px solid #bbb; border-radius: 5px;">
              <label for="rest_form_method">Request type:</label>
              <select class="form-select my-2" aria-label="Request type" id="rest_form_method" name="rest_form_method">
                <option value="">Choose an option</option>
                <option value="GET">GET</option>
                <option value="POST">POST</option>
                <option value="PUT">PUT</option>
                <option value="DELETE">DELETE</option>
              </select>
            </div>
            <div class="form-group">
              <label for="rest_form_resource_id">Resource identifier:</label>
              <input type="text"
                class="form-control
                resource my-2"
                id="rest_form_resource_id"
                placeholder="Recource id"
                name="rest_form_resource_id"
              >
            </div>
            <!-- Hidden csrf token for check when form submition -->
            <input type="hidden"
                class="form-control resource my-2"
                id="csrf_token"
                name="csrf_token"
                value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>"
            >
            <!-- Hidden inputs for validating the request on the server -->
            <input type="hidden"
                class="form-control
                resource my-2"
                id="api_key"
                name="api_key"
                value="<?php echo isset($_SESSION['user']['api_key']) ? $_SESSION['user']['api_key'] : '';?>"
            >
            <input type="hidden"
                class="form-control
                resource my-2"
                id="email"
                name="email"
                value="<?php echo isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : ''; ?>"
            >
            <input type="hidden"
                class="form-control
                resource my-2"
                id="jwt_token"
                name="jwt_token"
                value="<?php echo $_SESSION['user']['jwt_token'] ?? '';?>"
            >

            <button type="submit" name="submit" value="submit" class="btn btn-primary btn-customized mt-4">
              Make Request
            </button>
          </form>
          <!-- Form end -->
      </div>
    </div>
  </div>

   <!-- Result Display -->
    <!-- Make a dynamic table to view data from the API -->
  <div class="result" style="color:grey">
    <p class="d-flex justify-content-center"> API Data Set Representation</p>
    <table class="table" id="api-table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Placeholder header</th>
          <th scope="col">Placeholder header</th>
          <th scope="col">Placeholder header</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>#</td>
          <td>Placeholder Data</td>
          <td>Placeholder Data</td>
          <td>Placeholder Data</td>
        </tr>
      </tbody>
    </table>
  </div>
