# TeamFlow API - Team Management & Productivity Platform

A streamlined Laravel REST API for team collaboration, project management, task tracking, and time management.

## 📋 Features

### Core Features
- **User Authentication** - Secure registration and login with Laravel Sanctum
- **Workspace Management** - Create and manage team workspaces
- **Project Management** - Organize projects within workspaces
- **Task Management** - Create, assign, and track tasks with different priorities and statuses
- **Time Tracking** - Timer functionality to track time spent on tasks
- **Analytics**:
  - Workload analysis and distribution
  - Anomaly detection (stagnant and overdue tasks)
- **Recurring Tasks** - Set up tasks that repeat at regular intervals

## 🚀 Getting Started

### Prerequisites
- PHP 8.2 or higher
- Composer
- SQLite or MySQL
- Postman (for testing)

### Installation

1. **Clone & Install**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Setup Database** (SQLite by default)
   ```bash
   php artisan migrate
   ```

3. **Start Server**
   ```bash
   php artisan serve
   ```
   Server runs on: `http://localhost:8000`

## 🧪 Testing with Postman

1. Import `TeamFlow_API.postman_collection.json` into Postman
2. Set environment variables:
   - `base_url` = `http://localhost:8000`
   - `token` = (obtained after login)
3. Test the complete API workflow from authentication to task management

## 📁 Project Structure

```
app/
├── Http/Controllers/API/          # API endpoints
│   ├── AuthController.php
│   ├── WorkspaceController.php
│   ├── ProjectController.php
│   ├── TaskController.php
│   ├── TaskTimerController.php
│   ├── ReportController.php
│   └── RecurringTaskController.php
│
├── Models/                        # Eloquent models
│   ├── User.php
│   ├── Workspace.php
│   ├── Project.php
│   ├── Task.php
│   ├── TaskTimer.php
│   └── RecurringTask.php
│
└── Policies/                      # Authorization policies

database/
├── migrations/                    # Database schema
└── factories/                     # Model factories

routes/
└── api.php                        # All API routes
```

## 🔐 Security

- **Authentication** - Laravel Sanctum token-based auth
- **Authorization** - Policy-based access control
- **Validation** - All inputs validated before processing
- **Password Hashing** - bcrypt encryption

## ✅ Implemented Endpoints

### Authentication
- `POST /register` - Create new account
- `POST /login` - Get authentication token
- `GET /user` - Get current user profile
- `POST /logout` - Invalidate token

### Workspaces
- `GET /workspaces` - List all workspaces
- `POST /workspaces` - Create workspace
- `GET /workspaces/{id}` - Get workspace details
- `PUT /workspaces/{id}` - Update workspace
- `DELETE /workspaces/{id}` - Delete workspace

### Projects
- `POST /workspaces/{id}/projects` - Create project
- `GET /projects/{id}` - Get project details
- `PUT /projects/{id}` - Update project
- `DELETE /projects/{id}` - Delete project

### Tasks
- `GET /projects/{id}/tasks` - List tasks (with filters)
- `POST /projects/{id}/tasks` - Create task
- `GET /tasks/{id}` - Get task details
- `PUT /tasks/{id}` - Update task
- `DELETE /tasks/{id}` - Delete task

### Task Timers
- `POST /tasks/{id}/timer/start` - Start tracking time
- `POST /tasks/timer/{id}/stop` - Stop tracking time
- `GET /tasks/{id}/timer/current` - Get running timer
- `GET /tasks/{id}/timers` - Get timer history

### Reports
- `GET /reports/workload/{projectId}` - Team workload analysis
- `GET /reports/anomalies/{projectId}` - Find problem tasks

### Recurring Tasks
- `POST /projects/{id}/recurring-tasks` - Create recurring task
- `GET /recurring-tasks/{id}` - Get recurring task
- `PUT /recurring-tasks/{id}` - Update recurring task
- `DELETE /recurring-tasks/{id}` - Delete recurring task

## 📦 Tech Stack

- **Framework** - Laravel 12
- **Authentication** - Laravel Sanctum
- **Database** - SQLite/MySQL
- **Testing** - Postman Collection
- **Authorization** - Laravel Policies

---

**Last Updated:** March 26, 2026
