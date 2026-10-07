# ToDoList App (Backend project)

A Laravel-based RESTful API for managing personal tasks with authentication, task filtering, searching, sorting, and pagination.
This project was built to practice backend development using Laravel, RESTful API architecture, Laravel Sanctum, Eloquent ORM, API Resources, and request validation.

# Overview
ToDo List API provides a backend system for users to create and manage their own tasks.
Each authenticated user can manage their tasks with features such as:

 Creating tasks
 Viewing tasks
 Updating tasks
 Deleting tasks
 Filtering by status
 Filtering by priority
 Searching by title or description
 Sorting by creation date
 Paginating task results

The API uses Laravel Sanctum for authentication and ensures that task operations are performed within the authenticated user's data.

# Features
# Authentication
 User registration
 User login
 Token-based authentication with Laravel Sanctum
 User logout
 Retrieve authenticated user

# Task Management
 Create a task
 View user's tasks
 View a specific task
 Update a task
 Delete a task
 Assign tasks to authenticated users

# Task Filtering & Search
Tasks can be filtered by:
 Status
 Priority

Tasks can also be searched using:
 Title
 Description

# Sorting
Task results can be sorted by creation date:
 Latestt
 Oldest

# Pagination
Task lists use pagination with 10 tasks per page.

# User Management
Authenticated users can access user-related API resources, including:
 List users
 Create users
 View a user with their tasks
 Update user information
 Delete users

# Tech Stack
 PHP
 Laravel
 Laravel Sanctum
 Eloquent ORM
 RESTful API
 Laravel API Resources
 Form Request Validation
 MySQL
 Postman
 Git & GitHub

# Authentication Flow
The authentication flow uses Laravel Sanctum API tokens:
Register -> Login -> Generate API Token -> Send Bearer Token -> Access Protected Endpoints

Protected endpoints require:
Authorization: Bearer YOUR_TOKEN
Accept: application/json

# API Endpoints
# Authentication:
Post= /api/register -> Register a new user           
Post= /api/login    -> Login and receive API token   
Post= /api/logout-> Logout
GET=  /api/user  -> Get authenticated user        

# Tasks
All task endpoints require authentication.
GET= /api/task -> Get authenticated user's tasks
POST= /api/task -> Create a new task
GET= /api/task/{id} -> Get a specific task          
PUT/PATCH= /api/task/{id} -> Update a task                
DELETE= /api/task/{id} -> Delete a task                

# Task Query Parameters
The task endpoint supports filtering, searching, and sorting.

## Filter by Status
GET /api/task?status=completed

## Filter by Priority
GET /api/task?priority=high

## Search Tasks
Searches through both the task title and description.
GET /api/task?search=Laravel

## Sort by Latest
GET /api/task?sort=latest

## Sort by Oldest
GET /api/task?sort=oldest

## Combine Parameters
The query parameters can also be combined.
GET /api/task?status=pending&priority=high&sort=latest

# Pagination
Tasks are automatically paginated with 10 tasks per page.
GET /api/task?page=2

# User Endpoints
User management endpoints require authentication: 
GET= /api/user -> Get all users           
POST= /api/user -> Create a user            
GET= /api/user/{id}-> Get user with their tasks |
PUT/PATCH= /api/user/{id} -> Update user             
DELETE= /api/user/{id} -> Delete user          

# Task Query Flow
The task listing endpoint processes queries in the following order:
text
Authenticated User
- User's Tasks
- Filter by Status
- Filter by Priority
- Sort by Created Date
- Search Title / Description
- Pagination
- Task Resource Response

# Main Components
AuthController
Handles:
 Registration
 Login
 Logout
 Sanctum token generation

TaskController
Handles:
 Task CRUD
 Filtering
 Searching
 Sorting
 Pagination
 User-specific task access

UserController
Handles user resource operations and retrieving a user's related tasks

StoreTaskRequest & UpdateTaskRequest
Handle task request validation.

# Installation
1. Clone the repository
git clones://github.com/AlyaArilda/ToDoListApp.git
2. Enter the project directory
cd ToDoListApp
3. Install PHP dependencies
composer install
4. Install frontend dependencies
npm install
5. Create the environment file
cp .env.example .env
6. Generate application key
php artisan key:generate
7. Configure the database
Update the database configuration in .env:
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
8. Run migrations
php artisan migrate
9. Start the Laravel server
php artisan serve
The API will be available at:
text://127.0.0.1:8000

# API Testing
The API can be tested using Postman.
Recommended testing flow:
Register -> Login -> Copy API Token -> Set Bearer Token -> Create / Read / Update / Delete Tasks -> Filter / Search / Sort / Paginate

# Backend Concepts Demonstrated
This project demonstrates practical experience with:
 RESTful API development
 Laravel Sanctum authentication
 API middleware
 Eloquent ORM
 Model relationships
 CRUD operations
 Form Request validation
 API Resources
 Query parameters
 Filtering
 Searching
 Sorting
 Pagination
 User-scoped data access
 JSON API responses

# What I Learned
Through this project, I gained hands-on experience in:
 Building RESTful APIs using Laravel
 Implementing token-based authentication
 Protecting API routes with Sanctum middleware
 Working with Eloquent relationships
 Creating reusable API Resources
 Separating request validation from controllers
 Building flexible query-based filtering and search
 Implementing pagination for API responses
 Managing user-specific data

# Project Status
Completed — Backend API Project

This project was created as a backend development project to practice building a RESTful task management API with authentication and user-specific data management.

