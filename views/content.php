<div>
          <div class="row align-items-center" style="height: 100vh;">
            <div class="mx-auto col-10 col-md-8 col-lg-6">
            <!-- Form -->
            <form class="form-example" action="" method="post">
            <h1 class="text-center mb-3">Make request to the API</h1>
            <!-- Input fields -->
            <div class="form-group">
              <label for="request">Request type:</label>
              <!-- <input type="text" class="form-control request my-2" id="request" placeholder="Request type..." name="request"/> -->
              <select class="form-select my-2" aria-label="Request type">
                <option selected>Choose an option</option>
                <option value="1">GET</option>
                <option value="2">POST</option>
                <option value="3">PUT</option>
                <option value="3">PATCH</option>
                <option value="3">DELETE</option>
              </select>
            </div>
            <div class="form-group">
              <label for="request">Action type:</label>
              <!-- <input type="text" class="form-control request my-2" id="request" placeholder="Request type..." name="request"/> -->
              <select class="form-select my-2" aria-label="Request type">
                <option selected>Choose an option</option>
                <option value="1">Get(view) collection</option>
                <option value="2">Get(view) specific resource ID</option>
                <option value="3">Save Resource</option>
                <option value="3">Update Resource</option>
                <option value="3">Delete Resource</option>
              </select>
            </div>
            <div class="form-group">
              <label for="resource">Resource type:</label>
              <!-- <input type="text" class="form-control resource my-2" id="resource" placeholder="Recource type..." name="resource"/> -->
              <select class="form-select my-2" aria-label="Resource type">
                <option selected>Choose an option</option>
                <option value="1">Users</option>
                <option value="2">Tasks</option>
              </select>
            </div>

            <button type="submit" class="btn btn-primary btn-customized mt-4">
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