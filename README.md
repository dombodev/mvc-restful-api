Web application for making http request to exposed RESTful application.

# Key features
- Vanila PHP
- Web application for making http request to exposed RESTful application
- CRUD operations of the API resources
- Separated RESTful API endpoints for raw HTTP requests
- MVC design pattern
- User Authentication
- JWT access/refresh token layer for Authorization to api resources
- Docker containers

### Installation
1. **Clone the repository**: into your local machine server directory /mvc-restful-api
- [git clone [https://gitlab.com/dobodev/mvc-restful-api.git]](git clone [https://gitlab.com/dobodev/mvc-restful-api.git])
2. **Navigate to the project directory**:
- cd mvc-restful-api
3. Rename the file [.env.example] => [.env]
4. Set the correct environment variables into the [.env] file

### localhost || VM
## Requirements
To run this project, you need to have the following installed on your system:

- PHP 8.0^
- MySQL 8^
- Apache Web Server 2.3^

**Database Setup**:
- Use the .sql file into [/_mysql/*.sql] and hydrate your database

**Install Prerequisites**

**Serve the app**
-- Run your local server in the app root directory

### Dockerize (assuming the host machine has installed Docker Engine && || Docker Desktop)
- **docker compose up --build**
- *(default run setup): go to  http://localhost:8008/*

## Configuration

Before running the project, you need to configure the following:

- No additional configuration

## Usage
1. Start the server, go to  [project_root/public/index.php] to access the web app interface
2. Register / Login with your User
3. Go to your profile/login page to get your JWT token for authentication of your user and authorization
to the API resources
4. If using the web interface, then you're good to go and make requests to the api for CRUD operations
OR
4. Use http client of your choice to make requests to the API endpoints with the Authentication header containing your JWT generated token in the Profile/Login page

## API Endpoints

Here are the available API endpoints:

- /project_folder/ApiSimulatedURI/users/ - GET - get all the users
- /project_folder/ApiSimulatedURI/users/{$id} - GET - get user by id
- /project_folder/ApiSimulatedURI/users/ - POST - INSERT dummy user to the API database
- /project_folder/ApiSimulatedURI/users/{$id} - PUT - Update user resource with dummy data, by $id
- /project_folder/ApiSimulatedURI/users/{$id} - DELETE - Delete user resource with, by $id

- /project_folder/ApiSimulatedURI/movies/ - GET - get all the movies
- /project_folder/ApiSimulatedURI/movies/{$id} - GET - get movie by id
- /project_folder/ApiSimulatedURI/movies/ - POST - INSERT dummy movie to the API database
- /project_folder/ApiSimulatedURI/movies/{$id} - PUT - Update movie resource with dummy data, by $id
- /project_folder/ApiSimulatedURI/movies/{$id} - DELETE - Delete movie resource with, by $id

![Image](./public/images/screenshots/api2_1.png)
![Image](./public/images/screenshots/api2_2.png)
![Image](./public/images/screenshots/api2_3.png)
![Image](./public/images/screenshots/api2_4.png)
![Image](./public/images/screenshots/api2_5.png)
![Image](./public/images/screenshots/api2_6.png)
![Image](./public/images/screenshots/api2_7.png)

