<div>
        <div class="row align-items-center" style="height: 100vh;">
          <div class="mx-auto col-10 col-md-8 col-lg-6">
           <!-- Form -->
            <form class="rest_form" id="rest_form" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="POST">
            <h1 class="text-center mb-3">Make request to the API</h1>
            <!-- Input fields -->
            <div class="form-group">
              <div class="form-group">
                <label for="rest_form_resource" class="rest_form_resource" style="font-weight:bold">Resource Data type:</label>
                <select class="form-select my-2" aria-label="Resource type" id="rest_form_resource" name="rest_form_resource" >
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
              <label for="rest_form_action">Action type:</label>
              <select class="form-select my-2" aria-label="Request type" id="rest_form_action" name="rest_form_action" >
                <option value="">Choose an option</option>
                <option value="collection">Read collection</option>
                <option value="collection_id">Read collection identifier (ID)</option>
                <option value="save">Create Resource</option>
                <option value="update">Update Resource</option>
                <option value="delete">Delete Resource</option>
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
          <!-- Make a dynamic table to view data from the API -->
        <div class="result" style="color:grey">
          <p> API Data Set Representation</p>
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
                <td>Placeholder1 data</td>
                <td>Placeholder2 data</td>
                <td>Placeholder3 data</td>
              </tr>             
            </tbody>
          </table>


        </div>

      </div>
    </div>

  </div>