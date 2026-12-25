# Development Notes

## 1. Docker Build

The Docker image is built using a multi-stage Dockerfile.

Command:

```bash
docker build -t tasktrack-web:1.0 .
```

The current directory must contain the Dockerfile. The dot at the end specifies the build context.

## 2. PHP Strict Types Error

During initial testing, PHP reported an error related to the strict_types declaration.

The PHP files were checked to ensure that:

- `declare(strict_types=1);` is the first statement.
- No unwanted characters or Byte Order Mark (BOM) appear before the PHP opening tag.

The Docker image was rebuilt after correcting the source files.

## 3. Docker Container Management

A container name conflict occurred when attempting to create another container with the same name.

The existing container was removed before creating the replacement.

## 4. Database Persistence

A named Docker volume called `tasktrack-data` was configured to preserve SQLite data.

The database was backed up and restored into the named volume.

The volume is mounted at:

`/var/www/html/storage`

This ensures that task data remains available when containers are recreated.

## 5. Docker Compose

Docker Compose was configured to use the existing database volume through:

```yaml
external: true
```

The application was successfully started and its health status was verified.

## 6. Git Repository

Git initially detected a repository in a parent directory.

A separate Git repository was initialized inside the TaskTrack-Web project directory.

The repository root was verified using:

```bash
git rev-parse --show-toplevel
```

## 7. Security and Excluded Files

The `.gitignore` file excludes:

- Composer dependencies (`vendor/`)
- Local database storage
- Environment configuration (`.env`)
- Database backup files
- Log files

These files should not be committed to the public repository.

## 8. Remote Deployment Experience

The project was deployed in a remote Linux environment using Docker.

### Challenges and Solutions

- **Repository Cloning:** The GitHub repository was cloned to the remote environment to use the original project source code.
- **Docker Configuration:** The Docker Compose configuration was used to build and run the application.
- **Database Persistence:** A named Docker volume was created to preserve SQLite data.
- **Container Health:** The container status and health endpoint were checked to verify successful startup.
- **Database Connectivity:** The health endpoint confirmed that the application could connect to the SQLite database.
- **Public Access:** The application port was exposed to allow access through the remote environment.

### Deployment Verification

The application was tested by accessing its public URL and checking its main functions, including adding tasks, completing tasks, and reopening tasks.