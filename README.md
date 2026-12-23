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

### Run with Docker (recommended)
Needs only Docker with Compose. No local PHP, Composer or MySQL.

```bash
cp .env.example .env
docker compose up --build
```

- Open http://localhost:8008/ (change `APP_PORT` in `.env` if the port is taken)
- Log in with the demo account `demo@example.test` / `demo-password`, or register your own
- Source edits show on refresh; rerun with `--build` after changing Composer dependencies
- The database is seeded on first start only; changes to `DB_*` need a fresh `api_mysql` volume

### Check the code
`ops/gate.sh` runs PHP_CodeSniffer, PHPStan and PHPUnit in a throwaway Docker stack with its own
in-memory MySQL, so it needs no `.env` and never touches your database.

Once per clone, `git config core.hooksPath .githooks` turns on the hook that blocks direct pushes
to `master` and force-pushes.

## Configuration

Before running the project, you need to configure the following:

- Every setting is explained in `.env.example`; the defaults work with Docker as they are
- Without Docker: run `composer install`, and set `DB_HOST` and `API_URI` in `.env` to match your server

## Usage
1. Start the server, go to  [project_root/public/index.php] to access the web app interface
2. Register / Login with your User
3. Open the Token page to get your JWT token for authentication of your user and authorization
to the API resources. It lasts 5 minutes; "Get a new token" renews it
4. If using the web interface, then you're good to go and make requests to the api for CRUD operations
OR
4. Use http client of your choice to make requests to the API endpoints with the Authentication header containing your JWT generated token from the Token page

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

