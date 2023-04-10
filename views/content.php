<div>
        <div class="row align-items-center" style="height: 100vh;">
          <div class="mx-auto col-10 col-md-8 col-lg-6">
           <!-- Form -->
            <form class="rest_form" id="rest_form" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="POST">
            <h1 class="text-center mb-3">Make request to the API</h1>
            <!-- Input fields -->
            <div class="form-group">
              <label for="rest_form_method">Request type:</label>
              <!-- <input type="text" class="form-control request my-2" id="request" placeholder="Request type..." name="request"/> -->
              <select class="form-select my-2" aria-label="Request type" id="rest_form_method" name="rest_form_method">
                <option value="">Choose an option</option>
                <option value="GET">GET</option>
                <option value="POST">POST</option>
                <option value="PUT">PUT</option>
                <option value="PATCH">PATCH</option>
                <option value="DELETE">DELETE</option>
              </select>
            </div>
            <div class="form-group">
              <label for="rest_form_action">Action type:</label>
              <!-- <input type="text" class="form-control request my-2" id="request" placeholder="Request type..." name="request"/> -->
              <select class="form-select my-2" aria-label="Request type" id="rest_form_action" name="rest_form_action" >
                <option value="">Choose an option</option>
                <option value="collection">View collection</option>
                <option value="collection_id">View Resource ID</option>
                <option value="save">Save Resource</option>
                <option value="update">Update Resource</option>
                <option value="delete">Delete Resource</option>
              </select>
            </div>
            <div class="form-group">
              <label for="rest_form_resource">Resource Data type:</label>
              <!-- <input type="text" class="form-control resource my-2" id="resource" placeholder="Recource type..." name="resource"/> -->
              <select class="form-select my-2" aria-label="Resource type" id="rest_form_resource" name="rest_form_resource" >
                <option value="">Choose an option</option>              
                <option value="users">Users</option>
                <option value="movies">Movies</option>
              </select>
            </div>
            <div class="form-group">
              <label for="rest_form_resource_id">Resource identifier:</label>
              <input type="text" class="form-control resource my-2" id="rest_form_resource_id" placeholder="Recource id" name="rest_form_resource_id"/>
            </div>
            <input type="hidden" class="form-control resource my-2" id="csrf_token" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>"/>
            


            <button type="submit" name="submit" value="submit" class="btn btn-primary btn-customized mt-4">
              Make Request
            </button>
          </form>
          <!-- Form end -->

          <!-- Result Display -->
        <div class="result" style="color:grey">
          <p> Results </p>
        </div>

      </div>
    </div>

  </div>