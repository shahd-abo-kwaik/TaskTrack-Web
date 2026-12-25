# TaskTrack Web

A lightweight and responsive task management web application built with PHP and SQLite. TaskTrack helps users organize their daily activities, track task progress, and manage their productivity.

## Features

- Add new tasks.
- View all saved tasks.
- Mark tasks as completed.
- Reopen completed tasks.
- Delete tasks with confirmation.
- Display total, active, and completed task statistics.
- Store task data using SQLite.
- Responsive user interface.
- Application health check endpoint.

## Technology Stack

- **Backend:** PHP 8.3
- **Web Server:** Apache
- **Database:** SQLite
- **Database Access:** PDO
- **Dependency Management:** Composer
- **Frontend:** HTML, CSS, JavaScript
- **Containerization:** Docker
- **Orchestration:** Docker Compose
- **CI:** GitHub Actions

## Project Structure

TaskTrack-Web/
├── src/
│   ├── index.php
│   ├── Database.php
│   ├── health.php
│   ├── app.js
│   └── style.css
├── docs/
│   ├── screenshots/
│   └── notes.md
├── scripts/
│   └── tasktrack.ps1
├── .github/
│   └── workflows/
│       └── docker-build.yml
├── composer.json
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── .gitignore
└── README.md

## Requirements

Before running the application, make sure you have:

- Docker Desktop or Docker Engine installed.
- Docker Compose v2 or later.

## Run with Docker Compose

### 1. Clone the repository

```bash
git clone https://github.com/shahd-abo-kwaik/TaskTrack-Web.git
cd TaskTrack-Web
```

### 2. Create the persistent Docker volume

```bash
docker volume create tasktrack-data
```

### 3. Build and start the application

```bash
docker compose up -d --build
```

### 4. Check the container status

```bash
docker compose ps
```

The container should be running and report a healthy status.

### 5. Open the application

Open your browser and visit:

http://localhost:8080

## Health Check

The application provides a health endpoint:

http://localhost:8080/health.php

It returns the application and database connection status.

## Configuration

| Setting | Value |
|---|---|
| Application port | 8080 |
| Container port | 80 |
| Database | SQLite |
| Database path | /var/www/html/storage/tasks.sqlite |
| Persistent volume | tasktrack-data |

The `DB_PATH` environment variable specifies the SQLite database location.

## Useful Docker Commands

### View running services

```bash
docker compose ps
```

### View application logs

```bash
docker compose logs -f web
```

### Stop the application

```bash
docker compose down
```

Stopping the application does not delete the persistent database volume.

### Remove the database permanently

Only when you intentionally want to delete all saved tasks:

```bash
docker volume rm tasktrack-data
```

## Continuous Integration

This repository includes a GitHub Actions workflow that automatically builds the Docker image when changes are pushed or pull requests are opened against the main or master branch.

The workflow checks whether the Docker image can be built successfully.

## Data Persistence

TaskTrack uses a named Docker volume to store its SQLite database.

This allows task data to remain available even when the application container is removed and recreated.

## Attribution

TaskTrack Web was developed as an original project for an Operating Systems Lab assignment. No third-party starter project was used.

## Helper Scripts

On Windows PowerShell, use the following commands:

- Build: `powershell -ExecutionPolicy Bypass -File .\scripts\tasktrack.ps1 build`
- Run: `powershell -ExecutionPolicy Bypass -File .\scripts\tasktrack.ps1 run`
- Stop: `powershell -ExecutionPolicy Bypass -File .\scripts\tasktrack.ps1 stop`
- Status: `powershell -ExecutionPolicy Bypass -File .\scripts\tasktrack.ps1 status`
- Logs: `powershell -ExecutionPolicy Bypass -File .\scripts\tasktrack.ps1 logs`
---



# Assignment #3 – Remote Deployment

## Deployment Environment

The TaskTrack Web application was deployed in a remote Linux environment using Docker through iXimiuz Playground.

## Deployment Requirements

The remote environment was checked to verify the availability of:

- Git
- Docker
- Docker Compose

## Deployment Steps

### 1. Clone the GitHub Repository

```bash
git clone https://github.com/shahd-abo-kwaik/TaskTrack-Web.git
cd TaskTrack-Web
```

### 2. Create the Persistent Volume

```bash
docker volume create tasktrack-data
```

### 3. Build and Run the Application

```bash
docker compose up -d --build
```

### 4. Verify the Running Container

```bash
docker compose ps
```

The container was successfully started and reported a healthy status.

### 5. Verify Application Health

```bash
curl http://localhost:8080/health.php
```

The health endpoint returned a successful response confirming that the application was running and the database was connected.

## Application Access

The application was accessed through the temporary public URL provided by iXimiuz Playground after exposing port 8080.

**Deployment Platform:** iXimiuz Playground

**Deployment Status:** Successfully deployed and tested during the available session.

**Note:** The public URL was temporary and depended on the active Playground session.

## Deployment Verification

The deployment was verified through the following checks:

- Git and Docker availability.
- Successful repository cloning.
- Docker image build completion.
- Running container status and health.
- Application health endpoint response.
- SQLite database connectivity.
- Successful access through the temporary public URL.